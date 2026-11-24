<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Las tarifas pasan a ser por país (GT/US). Se elimina el factor ciudad.
 */
class DropCiudadFromClaTarifas extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('cla_tarifas')) {
            return;
        }

        $driver = $this->db->DBDriver;

        if ($driver === 'MySQLi' || $driver === 'MySQL') {
            // Conserva la tarifa más alta por producto+país y desactiva duplicados.
            $this->db->query(
                'UPDATE cla_tarifas t
                 INNER JOIN (
                     SELECT producto, pais, MAX(monto) AS monto_max
                     FROM cla_tarifas
                     WHERE inactivo = 0
                     GROUP BY producto, pais
                     HAVING COUNT(*) > 1
                 ) d ON d.producto = t.producto AND d.pais = t.pais
                 SET t.inactivo = 1, t.date_update = NOW()
                 WHERE t.inactivo = 0 AND t.monto < d.monto_max'
            );
            $this->db->query(
                'UPDATE cla_tarifas t
                 INNER JOIN (
                     SELECT producto, pais, MAX(tarifa) AS tarifa_keep
                     FROM cla_tarifas
                     WHERE inactivo = 0
                     GROUP BY producto, pais
                     HAVING COUNT(*) > 1
                 ) d ON d.producto = t.producto AND d.pais = t.pais
                 SET t.inactivo = 1, t.date_update = NOW()
                 WHERE t.inactivo = 0 AND t.tarifa < d.tarifa_keep'
            );

            try {
                $this->db->query('ALTER TABLE cla_tarifas DROP FOREIGN KEY fk_tarifa_ciudad1');
            } catch (\Throwable) {
                // FK puede no existir en entornos ya alterados.
            }

            try {
                $this->db->query('ALTER TABLE cla_tarifas DROP INDEX fk_tarifa_ciudad1_idx');
            } catch (\Throwable) {
            }

            try {
                $this->db->query('ALTER TABLE cla_tarifas DROP INDEX index_producto_destino');
            } catch (\Throwable) {
            }

            if ($this->db->fieldExists('ciudad', 'cla_tarifas')) {
                $this->forge->dropColumn('cla_tarifas', 'ciudad');
            }

            try {
                $this->db->query('ALTER TABLE cla_tarifas ADD INDEX index_producto_pais (producto, pais)');
            } catch (\Throwable) {
            }

            return;
        }

        // SQLite / tests: solo quitar la columna si existe.
        if ($this->db->fieldExists('ciudad', 'cla_tarifas')) {
            $this->forge->dropColumn('cla_tarifas', 'ciudad');
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('cla_tarifas') || $this->db->fieldExists('ciudad', 'cla_tarifas')) {
            return;
        }

        $this->forge->addColumn('cla_tarifas', [
            'ciudad' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'pais',
            ],
        ]);
    }
}
