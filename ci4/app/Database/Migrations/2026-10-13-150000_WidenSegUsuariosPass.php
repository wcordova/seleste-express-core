<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * bcrypt no cabe en varchar(45). CI3 sigue leyendo la misma columna.
 */
class WidenSegUsuariosPass extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('seg_usuarios', [
            'pass' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->modifyColumn('seg_usuarios', [
            'pass' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => false,
            ],
        ]);
    }
}
