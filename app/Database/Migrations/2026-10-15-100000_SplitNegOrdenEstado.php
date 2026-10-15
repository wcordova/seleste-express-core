<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Separa neg_orden.estado en ciclo de vida, tracking y consolidado.
 * El repair lee el respaldo (estado viejo), así que volver a correr up()
 * no convierte un 3 nuevo (cancelada) en completada.
 *
 * MySQL confirma el DDL al vuelo. El DML se puede reaplicar desde
 * neg_orden_estado_bk si la migración falla a mitad.
 */
class SplitNegOrdenEstado extends Migration
{
    /** @var list<int> */
    private const VALIDOS = [0, 1, 2, 3, 4, 9, 11];

    public function up(): void
    {
        if ($this->yaMigrado()) {
            return;
        }

        if (! $this->db->tableExists('neg_orden_estado_bk')) {
            $this->abortarSiHayEstadosRaros();
            $this->crearRespaldo();
        }

        $this->agregarColumnas();
        $this->repararDesdeRespaldo();
        $this->ajustarEstado();
        $this->asegurarIndice('neg_orden', 'idx_neg_orden_estado', 'estado');
        $this->asegurarIndice('neg_orden', 'idx_neg_orden_tracking', 'tracking');
        $this->asegurarIndice('neg_orden', 'idx_neg_orden_consolidado', 'consolidado');
        $this->asegurarLlaveForanea();
        $this->asegurarChecks();
        $this->eliminarTriggers();
        $this->postChequeo();
    }

    public function down(): void
    {
        $this->db->resetDataCache();
        if (! $this->db->tableExists('neg_orden_estado_bk')) {
            throw new \RuntimeException('No está neg_orden_estado_bk; no se puede restaurar el estado anterior.');
        }

        $this->eliminarChecks();
        $this->eliminarLlaveForanea();
        $this->eliminarIndice('neg_orden', 'idx_neg_orden_tracking');
        $this->eliminarIndice('neg_orden', 'idx_neg_orden_consolidado');
        $this->eliminarIndice('neg_orden', 'idx_neg_orden_estado');

        $filas = $this->db->table('neg_orden_estado_bk')->get()->getResult();
        foreach ($filas as $fila) {
            $this->db->table('neg_orden')->where('orden', (int) $fila->orden)->update([
                'estado' => (int) $fila->estado,
            ]);
        }

        $tabla = $this->db->prefixTable('neg_orden');
        if ($this->db->fieldExists('tracking', 'neg_orden')) {
            $this->db->query('ALTER TABLE ' . $tabla . ' DROP COLUMN tracking');
        }
        if ($this->db->fieldExists('consolidado', 'neg_orden')) {
            $this->db->query('ALTER TABLE ' . $tabla . ' DROP COLUMN consolidado');
        }
        $this->db->resetDataCache();

        $this->restaurarTipoEstado();
        $this->recrearTriggers();
        $this->forge->dropTable('neg_orden_estado_bk', true);
    }

    private function yaMigrado(): bool
    {
        $this->db->resetDataCache();
        if (! $this->db->fieldExists('tracking', 'neg_orden')) {
            return false;
        }

        return ! $this->db->tableExists('neg_orden_estado_bk');
    }

    private function abortarSiHayEstadosRaros(): void
    {
        $rows = $this->db->table('neg_orden')->select('orden, estado')->get()->getResult();
        $mal  = [];
        foreach ($rows as $row) {
            if ($row->estado === null || ! in_array((int) $row->estado, self::VALIDOS, true)) {
                $mal[] = (int) $row->orden . '=' . ($row->estado === null ? 'NULL' : (string) (int) $row->estado);
            }
        }

        if ($mal !== []) {
            throw new \RuntimeException('Hay órdenes con estado no migrable: ' . implode(', ', $mal) . '.');
        }
    }

    private function crearRespaldo(): void
    {
        $destino = $this->db->prefixTable('neg_orden_estado_bk');
        $origen  = $this->db->prefixTable('neg_orden');
        $this->db->query('CREATE TABLE ' . $destino . ' AS SELECT orden, estado FROM ' . $origen);
        $this->db->resetDataCache();
    }

    private function agregarColumnas(): void
    {
        $campos = [];
        if (! $this->db->fieldExists('tracking', 'neg_orden')) {
            $tracking = [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'null'       => true,
                'comment'    => 'NULL sin enviar, 1 enviado, 2 recibido, 3 finalizado',
            ];
            if ($this->db->DBDriver === 'MySQLi') {
                $tracking['after'] = 'estado';
            }
            $campos['tracking'] = $tracking;
        }

        if (! $this->db->fieldExists('consolidado', 'neg_orden')) {
            $consolidado = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'comment'    => 'Consolidado vigente; NULL si no pertenece a uno',
            ];
            if ($this->db->DBDriver === 'MySQLi') {
                $consolidado['after'] = 'tracking';
            }
            $campos['consolidado'] = $consolidado;
        }

        foreach ($campos as $nombre => $definicion) {
            $this->forge->addColumn('neg_orden', [$nombre => $definicion]);
        }
    }

    private function repararDesdeRespaldo(): void
    {
        $vigente = $this->consolidadoVigente();
        $filas   = $this->db->table('neg_orden_estado_bk')->get()->getResult();
        foreach ($filas as $fila) {
            $viejo  = (int) $fila->estado;
            $orden  = (int) $fila->orden;
            $estado = match (true) {
                in_array($viejo, [1, 2, 3, 4, 11], true) => 1,
                $viejo === 9                             => 3,
                default                                  => $viejo,
            };
            $tracking = match ($viejo) {
                2       => 1,
                3       => 2,
                4       => 3,
                default => null,
            };
            $consolidado = in_array($viejo, [2, 3, 4, 11], true) ? ($vigente[$orden] ?? null) : null;

            $this->db->table('neg_orden')->where('orden', $orden)->update([
                'estado'      => $estado,
                'tracking'    => $tracking,
                'consolidado' => $consolidado,
            ]);
        }
    }

    /**
     * @return array<int, int> orden => consolidado con desconsolidado = 0, el más reciente
     */
    private function consolidadoVigente(): array
    {
        if (! $this->db->tableExists('neg_consolidado_orden')) {
            return [];
        }

        $rows = $this->db->table('neg_consolidado_orden')
            ->select('orden, consolidado, fecha_creacion')
            ->where('desconsolidado', 0)
            ->orderBy('fecha_creacion', 'DESC')
            ->orderBy('consolidado', 'DESC')
            ->get()
            ->getResult();

        $vigente = [];
        foreach ($rows as $row) {
            $orden = (int) $row->orden;
            if (! isset($vigente[$orden])) {
                $vigente[$orden] = (int) $row->consolidado;
            }
        }

        return $vigente;
    }

    private function ajustarEstado(): void
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            return;
        }

        $tabla = $this->db->prefixTable('neg_orden');
        $this->db->query(
            'ALTER TABLE ' . $tabla . " MODIFY estado TINYINT UNSIGNED NOT NULL DEFAULT 0 "
            . "COMMENT '0 iniciado, 1 completado, 3 cancelado'"
        );
    }

    private function asegurarLlaveForanea(): void
    {
        if ($this->db->DBDriver !== 'MySQLi' || $this->existeConstraint('fk_neg_orden_consolidado')) {
            return;
        }

        $tabla = $this->db->prefixTable('neg_orden');
        $ref   = $this->db->prefixTable('neg_consolidado');
        $this->db->query(
            'ALTER TABLE ' . $tabla
            . ' ADD CONSTRAINT fk_neg_orden_consolidado FOREIGN KEY (consolidado) REFERENCES '
            . $ref . ' (consolidado) ON DELETE NO ACTION ON UPDATE NO ACTION'
        );
    }

    private function asegurarChecks(): void
    {
        if (! $this->soportaCheck()) {
            return;
        }

        $tabla = $this->db->prefixTable('neg_orden');
        if (! $this->existeConstraint('chk_neg_orden_estado')) {
            $this->db->query(
                'ALTER TABLE ' . $tabla . ' ADD CONSTRAINT chk_neg_orden_estado CHECK (estado IN (0, 1, 3))'
            );
        }
        if (! $this->existeConstraint('chk_neg_orden_tracking')) {
            $this->db->query(
                'ALTER TABLE ' . $tabla
                . ' ADD CONSTRAINT chk_neg_orden_tracking CHECK (tracking IS NULL OR tracking BETWEEN 1 AND 3)'
            );
        }
    }

    private function postChequeo(): void
    {
        $antes = $this->conteos('neg_orden_estado_bk');
        $ahora = $this->conteos('neg_orden');
        $tabla = $this->db->prefixTable('neg_orden');
        $tracking = (int) $this->db->query(
            'SELECT COUNT(*) AS total FROM ' . $tabla . ' WHERE tracking IS NOT NULL'
        )->getRow()->total;

        $esperadosTracking    = ($antes[2] ?? 0) + ($antes[3] ?? 0) + ($antes[4] ?? 0);
        $esperadosIniciados   = $antes[0] ?? 0;
        $esperadosCompletados = ($antes[1] ?? 0) + ($antes[2] ?? 0) + ($antes[3] ?? 0) + ($antes[4] ?? 0) + ($antes[11] ?? 0);
        $esperadosCancelados  = $antes[9] ?? 0;

        $sinResiduos = ! isset($ahora[2]) && ! isset($ahora[4]) && ! isset($ahora[9]) && ! isset($ahora[11]);
        $ok          = ($ahora[0] ?? 0) === $esperadosIniciados
            && ($ahora[1] ?? 0) === $esperadosCompletados
            && ($ahora[3] ?? 0) === $esperadosCancelados
            && $tracking === $esperadosTracking
            && $sinResiduos;

        if (! $ok) {
            throw new \RuntimeException(sprintf(
                'El repair no cuadra. Antes %s, ahora %s, tracking %d (esperado %d).',
                json_encode($antes),
                json_encode($ahora),
                $tracking,
                $esperadosTracking
            ));
        }
    }

    /**
     * @return array<int, int>
     */
    private function conteos(string $tabla): array
    {
        $rows = $this->db->table($tabla)
            ->select('estado, COUNT(*) AS total')
            ->groupBy('estado')
            ->get()
            ->getResult();
        $out = [];
        foreach ($rows as $row) {
            $out[(int) $row->estado] = (int) $row->total;
        }

        return $out;
    }

    private function eliminarTriggers(): void
    {
        foreach ([
            'neg_consolidado_orden_AFTER_INSERT',
            'neg_consolidado_orden_AFTER_DELETE',
            'neg_orden_AFTER_INSERT',
            'neg_orden_AFTER_UPDATE',
        ] as $trigger) {
            $this->db->query('DROP TRIGGER IF EXISTS ' . $trigger);
        }
    }

    private function restaurarTipoEstado(): void
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            return;
        }

        $tabla = $this->db->prefixTable('neg_orden');
        $this->db->query(
            'ALTER TABLE ' . $tabla . ' MODIFY estado int(11) unsigned zerofill NOT NULL DEFAULT \'00000000000\' '
            . "COMMENT '0- iniciado\\n1- completado\\n..\\n9- cancelado\\n'"
        );
    }

    private function recrearTriggers(): void
    {
        $this->eliminarTriggers();
        $orden       = $this->db->prefixTable('neg_orden');
        $consolidado = $this->db->prefixTable('neg_consolidado');
        $pivot       = $this->db->prefixTable('neg_consolidado_orden');
        $historial   = $this->db->prefixTable('neg_orden_estados');
        $mysql       = $this->db->DBDriver === 'MySQLi';

        if ($mysql) {
            $this->db->query(
                'CREATE TRIGGER neg_orden_AFTER_INSERT AFTER INSERT ON ' . $orden . ' FOR EACH ROW '
                . 'BEGIN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'INICIADO\'; END'
            );
            $this->db->query(
                'CREATE TRIGGER neg_orden_AFTER_UPDATE AFTER UPDATE ON ' . $orden . ' FOR EACH ROW BEGIN '
                . 'IF NEW.estado = 1 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'COMPLETADO\'; END IF; '
                . 'IF NEW.estado = 2 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'ENVIADO\'; END IF; '
                . 'IF NEW.estado = 3 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'RECIBIDO\'; END IF; '
                . 'IF NEW.estado = 4 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'FINALIZADO\'; END IF; '
                . 'IF NEW.estado = 11 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'CONSOLIDADO\'; END IF; '
                . 'IF NEW.estado = 9 THEN INSERT INTO ' . $historial . ' SET orden = NEW.orden, user = NEW.user, estado = \'CANCELADO\'; END IF; '
                . 'END'
            );
            $this->db->query(
                'CREATE TRIGGER neg_consolidado_orden_AFTER_INSERT AFTER INSERT ON ' . $pivot . ' FOR EACH ROW BEGIN '
                . 'UPDATE ' . $consolidado . ' SET cantidad_guias = (SELECT COUNT(orden) FROM ' . $pivot . ' WHERE consolidado = NEW.consolidado) WHERE consolidado = NEW.consolidado; '
                . 'UPDATE ' . $orden . ' SET estado = 11 WHERE orden = NEW.orden; '
                . 'END'
            );
            $this->db->query(
                'CREATE TRIGGER neg_consolidado_orden_AFTER_DELETE AFTER DELETE ON ' . $pivot . ' FOR EACH ROW BEGIN '
                . 'UPDATE ' . $consolidado . ' SET cantidad_guias = (SELECT COUNT(orden) FROM ' . $pivot . ' WHERE consolidado = OLD.consolidado) WHERE consolidado = OLD.consolidado; '
                . 'UPDATE ' . $orden . ' SET estado = 1 WHERE orden = OLD.orden; '
                . 'END'
            );

            return;
        }

        $this->db->query(
            'CREATE TRIGGER neg_orden_AFTER_INSERT AFTER INSERT ON ' . $orden . ' FOR EACH ROW BEGIN '
            . 'INSERT INTO ' . $historial . ' (orden, user, estado) VALUES (NEW.orden, NEW.user, \'INICIADO\'); END'
        );
        $this->db->query(
            'CREATE TRIGGER neg_orden_AFTER_UPDATE AFTER UPDATE ON ' . $orden . ' FOR EACH ROW BEGIN '
            . 'INSERT INTO ' . $historial . ' (orden, user, estado) SELECT NEW.orden, NEW.user, '
            . 'CASE NEW.estado WHEN 1 THEN \'COMPLETADO\' WHEN 2 THEN \'ENVIADO\' WHEN 3 THEN \'RECIBIDO\' '
            . 'WHEN 4 THEN \'FINALIZADO\' WHEN 11 THEN \'CONSOLIDADO\' WHEN 9 THEN \'CANCELADO\' ELSE NULL END '
            . 'WHERE NEW.estado IN (1, 2, 3, 4, 9, 11); END'
        );
        $this->db->query(
            'CREATE TRIGGER neg_consolidado_orden_AFTER_INSERT AFTER INSERT ON ' . $pivot . ' FOR EACH ROW BEGIN '
            . 'UPDATE ' . $consolidado . ' SET cantidad_guias = (SELECT COUNT(orden) FROM ' . $pivot . ' WHERE consolidado = NEW.consolidado) WHERE consolidado = NEW.consolidado; '
            . 'UPDATE ' . $orden . ' SET estado = 11 WHERE orden = NEW.orden; END'
        );
        $this->db->query(
            'CREATE TRIGGER neg_consolidado_orden_AFTER_DELETE AFTER DELETE ON ' . $pivot . ' FOR EACH ROW BEGIN '
            . 'UPDATE ' . $consolidado . ' SET cantidad_guias = (SELECT COUNT(orden) FROM ' . $pivot . ' WHERE consolidado = OLD.consolidado) WHERE consolidado = OLD.consolidado; '
            . 'UPDATE ' . $orden . ' SET estado = 1 WHERE orden = OLD.orden; END'
        );
    }

    private function eliminarChecks(): void
    {
        if (! $this->soportaCheck()) {
            return;
        }

        $tabla = $this->db->prefixTable('neg_orden');
        foreach (['chk_neg_orden_estado', 'chk_neg_orden_tracking'] as $nombre) {
            if ($this->existeConstraint($nombre)) {
                $this->db->query('ALTER TABLE ' . $tabla . ' DROP CHECK ' . $nombre);
            }
        }
    }

    private function eliminarLlaveForanea(): void
    {
        if ($this->db->DBDriver !== 'MySQLi' || ! $this->existeConstraint('fk_neg_orden_consolidado')) {
            return;
        }

        $this->db->query(
            'ALTER TABLE ' . $this->db->prefixTable('neg_orden') . ' DROP FOREIGN KEY fk_neg_orden_consolidado'
        );
    }

    private function asegurarIndice(string $tabla, string $indice, string $columna): void
    {
        foreach ($this->db->getIndexData($tabla) as $info) {
            if ($info->name === $indice) {
                return;
            }
        }

        $this->db->query(
            'CREATE INDEX ' . $indice . ' ON ' . $this->db->prefixTable($tabla) . ' (' . $columna . ')'
        );
    }

    private function eliminarIndice(string $tabla, string $indice): void
    {
        $existe = false;
        foreach ($this->db->getIndexData($tabla) as $info) {
            if ($info->name === $indice) {
                $existe = true;
                break;
            }
        }
        if (! $existe) {
            return;
        }

        if ($this->db->DBDriver === 'MySQLi') {
            $this->db->query('ALTER TABLE ' . $this->db->prefixTable($tabla) . ' DROP INDEX ' . $indice);

            return;
        }

        $this->db->query('DROP INDEX ' . $indice);
    }

    private function existeConstraint(string $nombre): bool
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            return false;
        }

        $row = $this->db->query(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS '
            . 'WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?',
            [$this->db->prefixTable('neg_orden'), $nombre]
        )->getRow();

        return $row !== null;
    }

    private function soportaCheck(): bool
    {
        if ($this->db->DBDriver !== 'MySQLi') {
            return false;
        }

        $version = (string) $this->db->getVersion();
        if (preg_match('/\d+\.\d+\.\d+/', $version, $coincidencias) !== 1) {
            return false;
        }

        $numero = $coincidencias[0];
        if (stripos($version, 'mariadb') !== false) {
            return version_compare($numero, '10.2.1', '>=');
        }

        return version_compare($numero, '8.0.16', '>=');
    }
}
