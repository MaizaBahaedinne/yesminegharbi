<?php

namespace App\Database\Migrations;

use App\Libraries\GuideText;
use CodeIgniter\Database\Migration;

/**
 * Guides multilingues : une ligne par langue, les versions d'un même guide partagent leur slug.
 * Ajoute les textes manquants de app/Database/Guides/{fr,en,ar} sans toucher aux guides déjà enregistrés.
 */
class AddGuideLanguages extends Migration
{
    public function up(): void
    {
        $indexes = $this->db->getIndexData('guides');
        if (! isset($indexes['slug_langue'])) {
            $this->db->query('ALTER TABLE ' . $this->db->prefixTable('guides') . (isset($indexes['slug']) ? ' DROP INDEX slug,' : '') . ' ADD UNIQUE KEY slug_langue (slug, langue)');
        }

        $now = date('Y-m-d H:i:s');
        foreach (glob(APPPATH . 'Database/Guides/*/*.md') ?: [] as $file) {
            $guide = GuideText::fromFile($file);
            if ($this->db->table('guides')->where(['slug' => $guide['slug'], 'langue' => $guide['langue']])->countAllResults() === 0) {
                $this->db->table('guides')->insert($guide + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        // Revenir à une seule langue supprimerait des textes : rien à défaire ici.
    }
}
