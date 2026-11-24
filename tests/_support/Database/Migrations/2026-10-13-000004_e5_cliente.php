<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E5Cliente extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'cliente'       => ['type' => 'INTEGER', 'auto_increment' => true],
            'cui'           => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'nombres'       => ['type' => 'VARCHAR', 'constraint' => 45],
            'apellidos'     => ['type' => 'VARCHAR', 'constraint' => 45],
            'correo'        => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'telefono'      => ['type' => 'VARCHAR', 'constraint' => 18, 'null' => true],
            'pais'          => ['type' => 'VARCHAR', 'constraint' => 2],
            'ciudad'        => ['type' => 'INTEGER', 'null' => true],
            'direccion1'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'codigo_postal' => ['type' => 'VARCHAR', 'constraint' => 8, 'null' => true],
            'nit'           => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'user_add'      => ['type' => 'INTEGER', 'null' => true],
            'date_add'      => ['type' => 'DATETIME', 'null' => true],
            'user_update'   => ['type' => 'INTEGER', 'null' => true],
            'date_update'   => ['type' => 'DATETIME', 'null' => true],
            'inactivo'      => ['type' => 'INTEGER', 'default' => 0],
        ]);
        $this->forge->addKey('cliente', true);
        $this->forge->createTable('neg_cliente');
    }

    public function down(): void
    {
        $this->forge->dropTable('neg_cliente', true);
    }
}
