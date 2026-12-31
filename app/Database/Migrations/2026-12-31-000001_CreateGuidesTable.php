<?php

namespace App\Database\Migrations;

use App\Libraries\GuideText;
use CodeIgniter\Database\Migration;

/** Guides en ligne, remplis avec les textes de app/Database/Guides. Ensuite, tout se modifie dans l'admin. */
class CreateGuidesTable extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('guides')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'slug'       => ['type' => 'VARCHAR', 'constraint' => 190],
                'titre'      => ['type' => 'VARCHAR', 'constraint' => 220],
                'resume'     => ['type' => 'TEXT', 'null' => true],
                'parcours'   => ['type' => 'VARCHAR', 'constraint' => 30],
                'langue'     => ['type' => 'VARCHAR', 'constraint' => 2, 'default' => 'fr'],
                'contenu'    => ['type' => 'LONGTEXT'],
                'statut'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'brouillon'],
                'ordre'      => ['type' => 'INT', 'default' => 0],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('slug');
            $this->forge->addKey(['statut', 'ordre']);
            // utf8mb4 : les prompts contiennent des émojis.
            $this->forge->createTable('guides', true, ['ENGINE' => 'InnoDB', 'DEFAULT CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci']);
        }

        $now = date('Y-m-d H:i:s');
        foreach (glob(APPPATH . 'Database/Guides/*.md') ?: [] as $file) {
            $guide = GuideText::fromFile($file);
            if ($this->db->table('guides')->where('slug', $guide['slug'])->countAllResults() === 0) {
                $this->db->table('guides')->insert($guide + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('guides', true);
    }
}
