<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Validation par Yesmine : une ligne par Profil Carrière (kind « profile ») ou par CV adapté (« cv »).
 * « content » : plan d'action d'un profil {strengths, gaps, steps}, ou {job, changes} d'un CV.
 */
class CareerReviewModel extends Model
{
    public const PLAN = ['strengths', 'gaps', 'steps'];

    protected $table         = 'career_reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kind', 'item_id', 'status', 'content', 'advice', 'reviewed_at'];
    protected $useTimestamps = true;

    public function of(string $kind, int $itemId): ?array
    {
        return self::decode($this->where('kind', $kind)->where('item_id', $itemId)->first());
    }

    /** Met en attente de validation. Un renvoi garde le plan et les conseils déjà écrits. */
    public function submit(int $userId, string $kind, int $itemId, ?array $content = null): void
    {
        $data = ['user_id' => $userId, 'kind' => $kind, 'item_id' => $itemId, 'status' => 'pending'];
        if ($content !== null) {
            $data['content'] = json_encode($content, JSON_UNESCAPED_UNICODE);
        }
        $known = $this->of($kind, $itemId);
        $known ? $this->update($known['id'], $data) : $this->insert($data);
    }

    /** Dernier Profil Carrière validé : le seul dont les réponses peuvent entrer dans un CV. */
    public function approvedProfileId(int $userId): ?int
    {
        $row = $this->where('user_id', $userId)->where('kind', 'profile')->where('status', 'approved')->orderBy('item_id', 'DESC')->first();

        return $row ? (int) $row['item_id'] : null;
    }

    /** Demandes avec le nom du client, celles en attente d'abord, de la plus ancienne à la plus récente. */
    public function listing(?string $status = null, int $limit = 200): array
    {
        $this->select('career_reviews.*, users.prenom, users.nom, users.email, cvs.titre AS cv_titre, career_profiles.version, career_profiles.data AS profile_data')
            ->select('COALESCE(cvs.updated_at, career_profiles.updated_at) AS item_updated_at', false)
            ->join('users', 'users.id = career_reviews.user_id')
            ->join('cvs', "cvs.id = career_reviews.item_id AND career_reviews.kind = 'cv'", 'left')
            ->join('career_profiles', "career_profiles.id = career_reviews.item_id AND career_reviews.kind = 'profile'", 'left');
        if ($status !== null) {
            $this->where('career_reviews.status', $status);
        }
        $rows = $this->orderBy("career_reviews.status = 'pending'", 'DESC', false)
            ->orderBy("CASE WHEN career_reviews.status = 'pending' THEN career_reviews.updated_at END", 'ASC', false)
            ->orderBy('career_reviews.updated_at', 'DESC')->findAll($limit);

        return array_map(static function (array $row): array {
            $row        = self::decode($row);
            $row['name'] = trim($row['prenom'] . ' ' . $row['nom']) ?: $row['email'];
            $row['subject'] = $row['kind'] === 'cv' ? (string) $row['cv_titre'] : (json_decode((string) $row['profile_data'], true)['job'] ?? '');
            $row['edited']  = $row['status'] === 'approved' && $row['item_updated_at'] > $row['reviewed_at'];

            return $row;
        }, $rows);
    }

    private static function decode(?array $row): ?array
    {
        if ($row) {
            $row['content'] = json_decode((string) $row['content'], true) ?: [];
        }

        return $row;
    }
}
