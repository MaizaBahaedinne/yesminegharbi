<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Brings older "testimonials" tables to the columns the application uses. */
class AlignTestimonialsTable extends Migration
{
    public function up(): void
    {
        $has = fn (string $field): bool => $this->db->fieldExists($field, 'testimonials');

        if (! $has('sort_order') && $has('position')) {
            $this->forge->modifyColumn('testimonials', [
                'position' => ['name' => 'sort_order', 'type' => 'INT', 'constraint' => 5, 'default' => 0],
            ]);
            $this->db->resetDataCache();
        }

        // First table format: French column names, all required.
        $legacy = [
            'message' => ['quote', ['type' => 'TEXT', 'null' => true]],
            'nom'     => ['author_name', ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true]],
            'poste'   => ['author_role', ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true]],
        ];
        foreach ($legacy as $old => [$new, $definition]) {
            if ($has($old) && ! $has($new)) {
                $this->forge->modifyColumn('testimonials', [$old => ['name' => $new] + $definition]);
                $this->db->resetDataCache();
            }
        }

        $columns = [
            'rating'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 5],
            'avatar_initials' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'avatar_color'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'sort_order'      => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
        ];
        $missing = array_filter($columns, static fn (string $name): bool => ! $has($name), ARRAY_FILTER_USE_KEY);
        if ($missing !== []) {
            $this->forge->addColumn('testimonials', $missing);
        }
    }

    public function down(): void
    {
        // Nothing to undo: the application needs these columns.
    }
}
