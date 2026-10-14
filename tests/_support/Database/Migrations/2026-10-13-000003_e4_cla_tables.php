<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E4ClaTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'tipo_producto' => ['type' => 'INTEGER', 'auto_increment' => true],
            'nombre'        => ['type' => 'VARCHAR', 'constraint' => 60],
            'user_add'      => ['type' => 'INTEGER', 'null' => true],
            'date_add'      => ['type' => 'DATETIME', 'null' => true],
            'user_update'   => ['type' => 'INTEGER', 'null' => true],
            'date_update'   => ['type' => 'DATETIME', 'null' => true],
            'inactivo'      => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('tipo_producto', true);
        $this->forge->createTable('cla_tipo_producto');

        $this->forge->addField([
            'producto'      => ['type' => 'INTEGER', 'auto_increment' => true],
            'tipo_producto' => ['type' => 'INTEGER'],
            'nombre'        => ['type' => 'VARCHAR', 'constraint' => 60],
            'descripcion'   => ['type' => 'TEXT', 'null' => true],
            'user_add'      => ['type' => 'INTEGER', 'null' => true],
            'date_add'      => ['type' => 'DATETIME', 'null' => true],
            'user_update'   => ['type' => 'INTEGER', 'null' => true],
            'date_update'   => ['type' => 'DATETIME', 'null' => true],
            'inactivo'      => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('producto', true);
        $this->forge->createTable('cla_productos');

        $this->forge->addField([
            'pais'        => ['type' => 'VARCHAR', 'constraint' => 2],
            'nombre'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'inactivo'    => ['type' => 'INTEGER', 'default' => 0],
            'user_add'    => ['type' => 'INTEGER', 'null' => true],
            'date_add'    => ['type' => 'DATETIME', 'null' => true],
            'user_update' => ['type' => 'INTEGER', 'null' => true],
            'date_update' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('pais', true);
        $this->forge->createTable('cla_paises');

        $this->forge->addField([
            'ciudad'      => ['type' => 'INTEGER', 'auto_increment' => true],
            'pais'        => ['type' => 'VARCHAR', 'constraint' => 2],
            'nombre'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'inactivo'    => ['type' => 'INTEGER', 'default' => 0],
            'user_add'    => ['type' => 'INTEGER', 'null' => true],
            'date_add'    => ['type' => 'DATETIME', 'null' => true],
            'user_update' => ['type' => 'INTEGER', 'null' => true],
            'date_update' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('ciudad', true);
        $this->forge->createTable('cla_ciudades');

        $this->forge->addField([
            'tarifa'        => ['type' => 'INTEGER', 'auto_increment' => true],
            'tipo_producto' => ['type' => 'INTEGER'],
            'producto'      => ['type' => 'INTEGER', 'null' => true],
            'pais'          => ['type' => 'VARCHAR', 'constraint' => 2],
            'ciudad'        => ['type' => 'INTEGER', 'null' => true],
            'monto'         => ['type' => 'DECIMAL', 'constraint' => '4,2'],
            'descripcion'   => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_add'      => ['type' => 'INTEGER', 'null' => true],
            'date_add'      => ['type' => 'DATETIME', 'null' => true],
            'user_update'   => ['type' => 'INTEGER', 'null' => true],
            'date_update'   => ['type' => 'DATETIME', 'null' => true],
            'inactivo'      => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('tarifa', true);
        $this->forge->createTable('cla_tarifas');
    }

    public function down(): void
    {
        $this->forge->dropTable('cla_tarifas', true);
        $this->forge->dropTable('cla_ciudades', true);
        $this->forge->dropTable('cla_paises', true);
        $this->forge->dropTable('cla_productos', true);
        $this->forge->dropTable('cla_tipo_producto', true);
    }
}
