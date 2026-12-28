# Transcription des réponses vocales

Service Whisper local, utilisé par le questionnaire du Profil Carrière. L'audio reste sur le serveur et n'est pas conservé.
Prévoir environ 1 Go de disque et 0,5 à 1 Go de mémoire.

Depuis le dossier du site, en root :

```bash
useradd -r -m -d /var/lib/whisper -s /sbin/nologin whisper
python3 -m venv /opt/whisper
/opt/whisper/bin/pip install --upgrade pip
/opt/whisper/bin/pip install -r tools/transcription/requirements.txt
cp tools/transcription/service.py /opt/whisper/service.py
cp tools/transcription/whisper.service /etc/systemd/system/whisper.service
systemctl daemon-reload
systemctl enable --now whisper
```

Au premier démarrage, le modèle (environ 460 Mo) est téléchargé. Le service est prêt quand cette commande répond `{"status": "ok"}` :

```bash
curl -s http://127.0.0.1:5001/
```

Puis, dans le fichier `.env` du site :

```ini
whisper.url = "http://127.0.0.1:5001"
```

Sans cette ligne, le bouton « Répondre à voix haute » n'apparaît pas. Ne pas ouvrir le port 5001 dans le pare-feu.

## Voix enregistrée pour les questions

Par défaut, les questions sont lues par la voix de l'appareil. Pour utiliser un enregistrement, déposer un MP3 dans
`public/assets/audio/career/{fr,en,ar}/{identifiant}.mp3`. Les identifiants sont les clés de `q` dans
`app/Language/fr/Career.php` (`s1.mp3`, `w3.mp3`, `hr_x1.mp3`…), et `follow_example.mp3`, `follow_action.mp3`,
`follow_number.mp3`, `follow_why.mp3` pour les relances. Une question sans fichier garde la voix de l'appareil.
