"""Transcription des vocaux du Profil Carrière avec Whisper, sur le serveur uniquement.

POST /transcribe?lang=fr   corps : fichier audio (webm, mp4, ogg, wav)   ->   {"text": "..."}
L'audio est traité en mémoire et n'est jamais écrit sur le disque.
Installation : voir README.md dans ce dossier.
"""
import io
import json
import os
import threading
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import parse_qs, urlparse

from faster_whisper import WhisperModel, decode_audio

MAX_BYTES = 4 * 1024 * 1024
MAX_SECONDS = 100
LANGS = ("fr", "en", "ar")

model = WhisperModel(
    os.environ.get("WHISPER_MODEL", "small"),
    device="cpu",
    compute_type="int8",
    cpu_threads=int(os.environ.get("WHISPER_THREADS", "2")),
)
# Un seul vocal à la fois : le processeur est partagé avec les sites. Au-delà de trois en attente, on refuse.
busy = threading.Lock()
queue = threading.BoundedSemaphore(4)


class Handler(BaseHTTPRequestHandler):
    timeout = 30

    def reply(self, status, data):
        body = json.dumps(data, ensure_ascii=False).encode()
        self.send_response(status)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def do_GET(self):
        self.reply(200, {"status": "ok"})

    def do_POST(self):
        url = urlparse(self.path)
        lang = parse_qs(url.query).get("lang", ["fr"])[0]
        size = int(self.headers.get("Content-Length") or 0)
        if url.path != "/transcribe" or lang not in LANGS or not 0 < size <= MAX_BYTES:
            return self.reply(400, {"error": "bad request"})
        audio = self.rfile.read(size)
        if not queue.acquire(blocking=False):
            return self.reply(503, {"error": "busy"})
        try:
            with busy:
                segments, _ = model.transcribe(
                    decode_audio(io.BytesIO(audio))[: MAX_SECONDS * 16000],
                    language=lang,
                    beam_size=1,
                    vad_filter=True,
                    condition_on_previous_text=False,
                )
                text = " ".join(s.text.strip() for s in segments).strip()
            self.reply(200, {"text": text})
        except Exception as error:  # fichier illisible
            print("transcription:", type(error).__name__, flush=True)
            self.reply(422, {"error": "unreadable"})
        finally:
            queue.release()

    def log_message(self, *args):
        pass


if __name__ == "__main__":
    ThreadingHTTPServer(("127.0.0.1", int(os.environ.get("WHISPER_PORT", "5001"))), Handler).serve_forever()
