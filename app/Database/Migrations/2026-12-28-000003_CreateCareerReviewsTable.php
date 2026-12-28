<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCareerReviewsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'kind'        => ['type' => 'VARCHAR', 'constraint' => 10],
            'item_id'     => ['type' => 'INT', 'unsigned' => true],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'pending'],
            'content'     => ['type' => 'MEDIUMTEXT', 'null' => true],
            'advice'      => ['type' => 'TEXT', 'null' => true],
            'reviewed_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['kind', 'item_id']);
        $this->forge->addKey(['status', 'updated_at']);
        $this->forge->addKey('user_id');
        $this->forge->createTable('career_reviews', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('career_reviews', true);
    }
}
