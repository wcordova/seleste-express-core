<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E2AuthTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'persona'   => ['type' => 'INTEGER', 'auto_increment' => true],
            'nombres'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'apellidos' => ['type' => 'VARCHAR', 'constraint' => 80],
            'email'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
        ]);
        $this->forge->addKey('persona', true);
        $this->forge->createTable('seg_personas');

        $this->forge->addField([
            'usuario'      => ['type' => 'INTEGER', 'auto_increment' => true],
            'persona'      => ['type' => 'INTEGER'],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'pass'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'fecha_expira' => ['type' => 'DATE', 'null' => true],
            'user_add'     => ['type' => 'INTEGER', 'null' => true],
            'inactivo'     => ['type' => 'INTEGER', 'default' => 0],
            'rol'          => ['type' => 'INTEGER', 'default' => 1],
        ]);
        $this->forge->addKey('usuario', true);
        $this->forge->createTable('seg_usuarios');

        $this->forge->addField([
            'tipo_cambio'  => ['type' => 'INTEGER', 'auto_increment' => true],
            'cambio'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'fecha_cambio' => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('tipo_cambio', true);
        $this->forge->createTable('cla_tipo_cambio');
    }

    public function down(): void
    {
        $this->forge->dropTable('cla_tipo_cambio', true);
        $this->forge->dropTable('seg_usuarios', true);
        $this->forge->dropTable('seg_personas', true);
    }
}
