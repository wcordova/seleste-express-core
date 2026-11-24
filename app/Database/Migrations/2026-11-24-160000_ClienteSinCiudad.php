<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * El cliente queda asociado solo al país. La ciudad/departamento es del envío (orden).
 */
class ClienteSinCiudad extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('neg_cliente') || ! $this->db->fieldExists('ciudad', 'neg_cliente')) {
            return;
        }

        $driver = $this->db->DBDriver;
        if ($driver === 'MySQLi' || $driver === 'MySQL') {
            $this->db->query('ALTER TABLE neg_cliente MODIFY ciudad INT(11) NULL DEFAULT NULL');
            $this->db->query('UPDATE neg_cliente SET ciudad = NULL');

            return;
        }

        // SQLite / tests: recrear columna como nullable vía forge si el driver lo permite.
        $this->forge->modifyColumn('neg_cliente', [
            'ciudad' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
        ]);
        $this->db->table('neg_cliente')->set('ciudad', null)->update();
    }

    public function down(): void
    {
        if (! $this->db->tableExists('neg_cliente') || ! $this->db->fieldExists('ciudad', 'neg_cliente')) {
            return;
        }

        $driver = $this->db->DBDriver;
        if ($driver === 'MySQLi' || $driver === 'MySQL') {
            $this->db->query('UPDATE neg_cliente SET ciudad = 0 WHERE ciudad IS NULL');
            $this->db->query('ALTER TABLE neg_cliente MODIFY ciudad INT(11) NOT NULL');
        }
    }
}
