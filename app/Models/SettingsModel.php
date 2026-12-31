<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    /** Informations des mentions légales, à remplir dans l'admin (clés « legal_… »). */
    public const LEGAL = ['name' => 'Nom ou raison sociale', 'form' => 'Forme juridique', 'number' => 'Identifiant fiscal ou numéro d’entreprise', 'address' => 'Adresse', 'phone' => 'Téléphone', 'host' => 'Hébergeur : nom, adresse, site web'];

    protected $table      = 'settings';
    protected $primaryKey = 'key';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['key', 'value'];
    protected $useTimestamps    = true;
    protected $updatedField     = 'updated_at';
    protected $createdField     = '';

    /** Retourne les settings sous forme clé => valeur, sans les textes de la page À propos (App\Libraries\AboutPage). */
    public function getAll(): array
    {
        $rows = $this->notLike('key', 'about_', 'after')->findAll();
        $out  = [];
        foreach ($rows as $r) {
            $out[$r['key']] = $r['value'];
        }
        return $out;
    }

    /** Total des abonnés saisis dans les réglages (« 83K », « 1,2M »…), ex. « 215K ». */
    public static function totalFollowers(array $settings): string
    {
        $total = 0.0;
        foreach (['instagram', 'tiktok', 'linkedin', 'facebook'] as $network) {
            if (preg_match('/([\d.,]+)\s*([KM]?)/i', (string) ($settings[$network . '_followers'] ?? ''), $m)) {
                $total += (float) str_replace(',', '.', $m[1]) * ['' => 1, 'K' => 1e3, 'M' => 1e6][strtoupper($m[2])];
            }
        }

        return $total >= 1000 ? floor($total / 1000) . 'K' : (string) (int) $total;
    }

    /** Sauvegarde un tableau clé => valeur (INSERT OR UPDATE) */
    public function saveAll(array $data): void
    {
        $db = $this->db;
        foreach ($data as $key => $value) {
            $db->query(
                "INSERT INTO settings (`key`, `value`) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `updated_at` = NOW()",
                [$key, $value]
            );
        }
    }
}
