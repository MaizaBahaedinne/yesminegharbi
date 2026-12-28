<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCareerProfilesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'version'    => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 1],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'langue'     => ['type' => 'VARCHAR', 'constraint' => 2, 'default' => 'fr'],
            'answers'    => ['type' => 'MEDIUMTEXT', 'null' => true],
            'data'       => ['type' => 'MEDIUMTEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'status']);
        $this->forge->createTable('career_profiles', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('career_profiles', true);
    }
}
