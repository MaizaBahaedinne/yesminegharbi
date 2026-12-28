<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Profil Carrière : un brouillon au plus, une version active au plus, et les anciennes versions archivées.
 * « answers » garde les réponses brutes, « data » le profil que la personne relit et modifie.
 */
class CareerProfileModel extends Model
{
    protected $table         = 'career_profiles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'version', 'status', 'langue', 'answers', 'data'];
    protected $useTimestamps = true;

    public function current(int $userId, string $status): ?array
    {
        return $this->decode($this->where('user_id', $userId)->where('status', $status)->orderBy('id', 'DESC')->first());
    }

    public function findOwned(int $id, int $userId): ?array
    {
        return $this->decode($this->where('id', $id)->where('user_id', $userId)->where('status !=', 'draft')->first());
    }

    public function archived(int $userId): array
    {
        return $this->select('id, version, created_at')->where('user_id', $userId)->where('status', 'archived')->orderBy('version', 'DESC')->findAll();
    }

    /** Ouvre un brouillon, avec les réponses de la version active s'il y en a une. */
    public function startDraft(int $userId): array
    {
        $draft = $this->current($userId, 'draft');
        if ($draft === null) {
            $last = $this->where('user_id', $userId)->orderBy('version', 'DESC')->first();
            $this->insert([
                'user_id' => $userId,
                'version' => (int) ($last['version'] ?? 0) + 1,
                'status'  => 'draft',
                // La précision donnée à une relance rejoint la réponse : le nouveau parcours a droit à ses propres relances.
                'answers' => json_encode(array_map(static function (array $a): array {
                    if (isset($a['more'])) {
                        $a['text'] = trim(($a['text'] ?? '') . ' ' . $a['more']);
                    }
                    unset($a['more'], $a['asked']);

                    return $a;
                }, $this->current($userId, 'active')['answers'] ?? []), JSON_UNESCAPED_UNICODE),
                'data'    => '{}',
            ]);
            $draft = $this->current($userId, 'draft');
        }

        return $draft;
    }

    public function saveAnswers(int $id, array $answers, int $at): void
    {
        // « at » : question où reprendre.
        $this->update($id, ['answers' => json_encode($answers, JSON_UNESCAPED_UNICODE), 'data' => json_encode(['at' => $at])]);
    }

    /** Le brouillon devient la version active ; la précédente est archivée, jamais modifiée. */
    public function activate(array $draft, array $data, string $langue): void
    {
        $this->db->transStart();
        $this->where('user_id', $draft['user_id'])->where('status', 'active')->set(['status' => 'archived'])->update();
        $this->update($draft['id'], ['status' => 'active', 'langue' => $langue, 'data' => json_encode($data, JSON_UNESCAPED_UNICODE)]);
        $this->db->transComplete();
    }

    private function decode(?array $row): ?array
    {
        if ($row) {
            $row['answers'] = json_decode((string) $row['answers'], true) ?: [];
            $row['data']    = (json_decode((string) $row['data'], true) ?: []) + ['job' => '', 'domain' => '', 'years' => '', 'items' => []];
        }

        return $row;
    }
}
