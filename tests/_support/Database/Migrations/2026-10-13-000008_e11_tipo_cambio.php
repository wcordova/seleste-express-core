<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class E11TipoCambio extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addColumn('cla_tipo_cambio', [
            'user_add'   => ['type' => 'INTEGER', 'null' => true],
            'date_add'   => ['type' => 'DATETIME', 'null' => true],
            'comentario' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('cla_tipo_cambio', ['user_add', 'date_add', 'comentario']);
    }
}
