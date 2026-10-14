<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Bearer de la app móvil. `token` es el id; el secreto solo se guarda como SHA-256 en `token_hash`.
 * InnoDB y utf8mb4 (el charset sale de la conexión, utf8mb4).
 */
class CreateSegApiTokens extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'token'      => ['type' => 'INTEGER', 'auto_increment' => true],
            'usuario'    => ['type' => 'INTEGER'],
            'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
            'dispositivo' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'expira'     => ['type' => 'DATETIME'],
            'last_used'  => ['type' => 'DATETIME', 'null' => true],
            'revocado'   => ['type' => 'INTEGER', 'default' => 0],
            'date_add'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('token', true);
        $this->forge->addUniqueKey('token_hash');
        $this->forge->addKey('usuario');
        $this->forge->createTable('seg_api_tokens', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('seg_api_tokens', true);
    }
}
