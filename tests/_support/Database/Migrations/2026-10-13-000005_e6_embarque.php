<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E6Embarque extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'embarque'    => ['type' => 'INTEGER', 'auto_increment' => true],
            'descripcion' => ['type' => 'TEXT', 'null' => true],
            'estado'      => ['type' => 'INTEGER', 'default' => 0],
            'user_add'    => ['type' => 'INTEGER', 'null' => true],
            'date_add'    => ['type' => 'DATETIME', 'null' => true],
            'user_update' => ['type' => 'INTEGER', 'null' => true],
            'date_update' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('embarque', true);
        $this->forge->createTable('neg_embarque');

        $this->forge->addField([
            'consolidado' => ['type' => 'INTEGER', 'auto_increment' => true],
            'embarque'    => ['type' => 'INTEGER', 'null' => true],
        ]);
        $this->forge->addKey('consolidado', true);
        $this->forge->createTable('neg_consolidado');

        $this->forge->addField([
            'consolidado' => ['type' => 'INTEGER'],
            'orden'       => ['type' => 'INTEGER'],
        ]);
        $this->forge->createTable('neg_consolidado_orden');

        $this->forge->addField([
            'orden'             => ['type' => 'INTEGER'],
            'tarifa'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'envios_domesticos' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
        ]);
        $this->forge->createTable('neg_detalle_orden');

        $this->forge->addField([
            'orden'                => ['type' => 'INTEGER'],
            'cobro_origen_destino' => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->createTable('neg_orden');
    }

    public function down(): void
    {
        $this->forge->dropTable('neg_orden', true);
        $this->forge->dropTable('neg_detalle_orden', true);
        $this->forge->dropTable('neg_consolidado_orden', true);
        $this->forge->dropTable('neg_consolidado', true);
        $this->forge->dropTable('neg_embarque', true);
    }
}
