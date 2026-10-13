<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E9Consolidado extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->dropTable('neg_consolidado_orden', true);
        $this->forge->dropTable('neg_consolidado', true);

        $this->forge->addField([
            'consolidado'    => ['type' => 'INTEGER', 'auto_increment' => true],
            'anio'           => ['type' => 'INTEGER', 'null' => true],
            'no_referencia'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'cantidad_guias' => ['type' => 'INTEGER', 'default' => 0],
            'user'           => ['type' => 'INTEGER', 'null' => true],
            'fecha_creacion' => ['type' => 'DATETIME', 'null' => true],
            'observaciones'  => ['type' => 'TEXT', 'null' => true],
            'embarque'       => ['type' => 'INTEGER', 'null' => true],
            'estado'         => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('consolidado', true);
        $this->forge->createTable('neg_consolidado');

        $this->forge->addField([
            'consolidado'    => ['type' => 'INTEGER'],
            'orden'          => ['type' => 'INTEGER'],
            'fecha_creacion' => ['type' => 'DATETIME', 'null' => true],
            'user'           => ['type' => 'INTEGER', 'null' => true],
            'guia_madre'     => ['type' => 'INTEGER', 'default' => 0],
            'desconsolidado' => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey(['consolidado', 'orden'], true);
        $this->forge->createTable('neg_consolidado_orden');
    }

    public function down(): void
    {
        $this->forge->dropTable('neg_consolidado_orden', true);
        $this->forge->dropTable('neg_consolidado', true);
    }
}
