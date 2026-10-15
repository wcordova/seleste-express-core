<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E7Orden extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->dropTable('neg_detalle_orden', true);
        $this->forge->dropTable('neg_orden', true);

        $this->forge->addField([
            'orden'                => ['type' => 'INTEGER', 'auto_increment' => true],
            'anio'                 => ['type' => 'INTEGER', 'null' => true],
            'origen'               => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'ciudad_origen'        => ['type' => 'INTEGER', 'null' => true],
            'destino'              => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'ciudad_destino'       => ['type' => 'INTEGER', 'null' => true],
            'cliente_origen'       => ['type' => 'INTEGER', 'null' => true],
            'cliente_destino'      => ['type' => 'INTEGER', 'null' => true],
            'cobro_origen_destino' => ['type' => 'INTEGER', 'default' => 0],
            'fecha_creado'         => ['type' => 'DATETIME', 'null' => true],
            'estado'               => ['type' => 'INTEGER', 'default' => 0],
            'tracking'             => ['type' => 'INTEGER', 'null' => true],
            'consolidado'          => ['type' => 'INTEGER', 'null' => true],
            'user'                 => ['type' => 'INTEGER', 'null' => true],
            'embarque'             => ['type' => 'INTEGER', 'null' => true],
        ]);
        $this->forge->addKey('orden', true);
        $this->forge->createTable('neg_orden');

        $this->forge->addField([
            'detalle'                 => ['type' => 'INTEGER', 'auto_increment' => true],
            'orden'                   => ['type' => 'INTEGER'],
            'tipo_producto'           => ['type' => 'INTEGER'],
            'producto'                => ['type' => 'INTEGER'],
            'moneda_tarifa'           => ['type' => 'INTEGER', 'null' => true],
            'tarifa'                  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'moneda'                  => ['type' => 'INTEGER', 'null' => true],
            'valor_declarado'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'largo'                   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'ancho'                   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'alto'                    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'unidad_medida'           => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'peso_volumetrico'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'peso'                    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'unidad_peso'             => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'descripcion'             => ['type' => 'TEXT', 'null' => true],
            'medida_peso_volumetrico' => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'cambio'                  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'envios_domesticos'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
        ]);
        $this->forge->addKey('detalle', true);
        $this->forge->createTable('neg_detalle_orden');
    }

    public function down(): void
    {
        $this->forge->dropTable('neg_detalle_orden', true);
        $this->forge->dropTable('neg_orden', true);
    }
}
