<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E3CoreColumns extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addColumn('seg_personas', [
            'cui'         => ['type' => 'VARCHAR', 'constraint' => 18, 'null' => true],
            'telefono'    => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'sexo'        => ['type' => 'VARCHAR', 'constraint' => 1, 'null' => true],
            'inactivo'    => ['type' => 'INTEGER', 'default' => 0],
            'user_add'    => ['type' => 'INTEGER', 'null' => true],
            'user_update' => ['type' => 'INTEGER', 'null' => true],
            'date_update' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addColumn('seg_usuarios', [
            'user_update'   => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'date_update'   => ['type' => 'DATETIME', 'null' => true],
            'tipo_asociado' => ['type' => 'INTEGER', 'default' => 1],
        ]);

        $this->forge->addField([
            'rol'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'nombre'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'descripcion' => ['type' => 'TEXT', 'null' => true],
            'inactivo'    => ['type' => 'INTEGER', 'default' => 0],
            'user_add'    => ['type' => 'INTEGER', 'null' => true],
            'user_update' => ['type' => 'INTEGER', 'null' => true],
            'date_update' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('rol', true);
        $this->forge->createTable('seg_roles');
    }

    public function down(): void
    {
        $this->forge->dropTable('seg_roles', true);
    }
}
