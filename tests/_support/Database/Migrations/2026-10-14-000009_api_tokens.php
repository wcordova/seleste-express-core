<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Misma tabla que la migración de app, sobre SQLite de PHPUnit.
 */
class ApiTokens extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'token'       => ['type' => 'INTEGER', 'auto_increment' => true],
            'usuario'     => ['type' => 'INTEGER'],
            'token_hash'  => ['type' => 'VARCHAR', 'constraint' => 64],
            'dispositivo' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'expira'      => ['type' => 'DATETIME'],
            'last_used'   => ['type' => 'DATETIME', 'null' => true],
            'revocado'    => ['type' => 'INTEGER', 'default' => 0],
            'date_add'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('token', true);
        $this->forge->addUniqueKey('token_hash');
        $this->forge->addKey('usuario');
        $this->forge->createTable('seg_api_tokens');
    }

    public function down(): void
    {
        $this->forge->dropTable('seg_api_tokens', true);
    }
}
