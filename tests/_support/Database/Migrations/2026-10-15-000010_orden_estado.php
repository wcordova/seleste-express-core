<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Esquema ya reparado: los feature tests no corren la migración de producción.
 */
class OrdenEstado extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'orden_estado' => ['type' => 'INTEGER', 'auto_increment' => true],
            'orden'        => ['type' => 'INTEGER'],
            'fecha'        => ['type' => 'DATETIME', 'null' => true],
            'estado'       => ['type' => 'VARCHAR', 'constraint' => 45],
            'user'         => ['type' => 'INTEGER'],
        ]);
        $this->forge->addKey('orden_estado', true);
        $this->forge->addKey('orden');
        $this->forge->createTable('neg_orden_estados');
    }

    public function down(): void
    {
        $this->forge->dropTable('neg_orden_estados', true);
    }
}
