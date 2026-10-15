<?php

declare(strict_types=1);

use App\Database\Migrations\SplitNegOrdenEstado;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class OrdenEstadoMigrationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    protected function tearDown(): void
    {
        foreach ([
            'neg_consolidado_orden_AFTER_INSERT',
            'neg_consolidado_orden_AFTER_DELETE',
            'neg_orden_AFTER_INSERT',
            'neg_orden_AFTER_UPDATE',
        ] as $trigger) {
            db_connect()->query('DROP TRIGGER IF EXISTS ' . $trigger);
        }

        parent::tearDown();
    }

    public function testReparaEstadosYElDownRestaura(): void
    {
        $this->esquemaViejo();
        require_once APPPATH . 'Database/Migrations/2026-10-15-100000_SplitNegOrdenEstado.php';
        $ids = $this->cargarEstadosViejos();
        $this->triggersDePrueba();

        $migration = new SplitNegOrdenEstado();
        $migration->up();

        $this->assertSame([], $this->nombresTriggers());

        $fila = static fn (int $id): object => db_connect()->table('neg_orden')->where('orden', $id)->get()->getRow();

        $this->assertSame(0, (int) $fila($ids[0])->estado);
        $this->assertNull($fila($ids[0])->tracking);

        $this->assertSame(1, (int) $fila($ids[1])->estado);
        $this->assertNull($fila($ids[1])->tracking);
        $this->assertNull($fila($ids[1])->consolidado);

        $enviada = $fila($ids[2]);
        $this->assertSame(1, (int) $enviada->estado);
        $this->assertSame(1, (int) $enviada->tracking);
        $this->assertSame($ids['c1'], (int) $enviada->consolidado);

        $recibida = $fila($ids[3]);
        $this->assertSame(1, (int) $recibida->estado);
        $this->assertSame(2, (int) $recibida->tracking);
        $this->assertSame($ids['c1'], (int) $recibida->consolidado);

        $finalizada = $fila($ids[4]);
        $this->assertSame(1, (int) $finalizada->estado);
        $this->assertSame(3, (int) $finalizada->tracking);
        $this->assertSame($ids['c2'], (int) $finalizada->consolidado);

        $cancelada = $fila($ids[9]);
        $this->assertSame(3, (int) $cancelada->estado);
        $this->assertNull($cancelada->tracking);
        $this->assertNull($cancelada->consolidado);

        $activa = $fila($ids['11a']);
        $this->assertSame(1, (int) $activa->estado);
        $this->assertNull($activa->tracking);
        $this->assertSame($ids['c1'], (int) $activa->consolidado);

        $suelta = $fila($ids['11b']);
        $this->assertSame(1, (int) $suelta->estado);
        $this->assertNull($suelta->consolidado);

        $migration->down();

        db_connect()->resetDataCache();
        $this->assertFalse(db_connect()->fieldExists('tracking', 'neg_orden'));
        $this->assertFalse(db_connect()->tableExists('neg_orden_estado_bk'));
        $this->assertSame(0, (int) $fila($ids[0])->estado);
        $this->assertSame(1, (int) $fila($ids[1])->estado);
        $this->assertSame(2, (int) $fila($ids[2])->estado);
        $this->assertSame(3, (int) $fila($ids[3])->estado);
        $this->assertSame(4, (int) $fila($ids[4])->estado);
        $this->assertSame(9, (int) $fila($ids[9])->estado);
        $this->assertSame(11, (int) $fila($ids['11a'])->estado);
        $this->assertCount(4, $this->nombresTriggers());
    }

    public function testAbortaSiHayUnEstadoDesconocido(): void
    {
        $this->esquemaViejo();
        require_once APPPATH . 'Database/Migrations/2026-10-15-100000_SplitNegOrdenEstado.php';
        db_connect()->table('neg_orden')->insert([
            'anio'   => 2026,
            'origen' => 'GT',
            'estado' => 7,
            'user'   => 1,
        ]);
        $id = (int) db_connect()->insertID();

        try {
            (new SplitNegOrdenEstado())->up();
            $this->fail('La migración debió abortar.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString((string) $id, $e->getMessage());
        }

        $this->assertFalse(db_connect()->fieldExists('tracking', 'neg_orden'));
        $this->assertSame(7, (int) db_connect()->table('neg_orden')->where('orden', $id)->get()->getRow()->estado);
    }

    private function esquemaViejo(): void
    {
        foreach ([
            'neg_consolidado_orden_AFTER_INSERT',
            'neg_consolidado_orden_AFTER_DELETE',
            'neg_orden_AFTER_INSERT',
            'neg_orden_AFTER_UPDATE',
        ] as $trigger) {
            db_connect()->query('DROP TRIGGER IF EXISTS ' . $trigger);
        }

        $tabla = db_connect()->prefixTable('neg_orden');
        if (db_connect()->fieldExists('tracking', 'neg_orden')) {
            db_connect()->query('ALTER TABLE ' . $tabla . ' DROP COLUMN tracking');
        }
        if (db_connect()->fieldExists('consolidado', 'neg_orden')) {
            db_connect()->query('ALTER TABLE ' . $tabla . ' DROP COLUMN consolidado');
        }
        db_connect()->resetDataCache();
        if (db_connect()->tableExists('neg_orden_estado_bk')) {
            db_connect()->query('DROP TABLE ' . db_connect()->prefixTable('neg_orden_estado_bk'));
        }

        db_connect()->table('neg_consolidado_orden')->emptyTable();
        db_connect()->table('neg_orden_estados')->emptyTable();
        db_connect()->table('neg_orden')->emptyTable();
        db_connect()->table('neg_consolidado')->emptyTable();
    }

    /**
     * @return array<int|string, int>
     */
    private function cargarEstadosViejos(): array
    {
        $db = db_connect();
        $db->table('neg_consolidado')->insert(['anio' => 2026, 'user' => 1, 'estado' => 0]);
        $c1 = (int) $db->insertID();
        $db->table('neg_consolidado')->insert(['anio' => 2026, 'user' => 1, 'estado' => 0]);
        $c2 = (int) $db->insertID();

        $ids = ['c1' => $c1, 'c2' => $c2];
        foreach ([0, 1, 2, 3, 4, 9] as $estado) {
            $db->table('neg_orden')->insert([
                'anio'   => 2026,
                'origen' => 'GT',
                'estado' => $estado,
                'user'   => 1,
            ]);
            $ids[$estado] = (int) $db->insertID();
        }
        foreach (['11a', '11b'] as $clave) {
            $db->table('neg_orden')->insert([
                'anio'   => 2026,
                'origen' => 'GT',
                'estado' => 11,
                'user'   => 1,
            ]);
            $ids[$clave] = (int) $db->insertID();
        }

        $db->table('neg_consolidado_orden')->insertBatch([
            ['consolidado' => $c1, 'orden' => $ids[2], 'desconsolidado' => 0, 'user' => 1, 'fecha_creacion' => '2026-01-02 00:00:00'],
            ['consolidado' => $c1, 'orden' => $ids[3], 'desconsolidado' => 0, 'user' => 1, 'fecha_creacion' => '2026-01-03 00:00:00'],
            ['consolidado' => $c1, 'orden' => $ids[4], 'desconsolidado' => 1, 'user' => 1, 'fecha_creacion' => '2026-02-01 00:00:00'],
            ['consolidado' => $c2, 'orden' => $ids[4], 'desconsolidado' => 0, 'user' => 1, 'fecha_creacion' => '2026-01-01 00:00:00'],
            ['consolidado' => $c1, 'orden' => $ids['11a'], 'desconsolidado' => 0, 'user' => 1, 'fecha_creacion' => '2026-01-04 00:00:00'],
            ['consolidado' => $c1, 'orden' => $ids['11b'], 'desconsolidado' => 1, 'user' => 1, 'fecha_creacion' => '2026-01-05 00:00:00'],
        ]);

        return $ids;
    }

    private function triggersDePrueba(): void
    {
        $orden = db_connect()->prefixTable('neg_orden');
        $hist  = db_connect()->prefixTable('neg_orden_estados');
        $pivot = db_connect()->prefixTable('neg_consolidado_orden');
        db_connect()->query(
            'CREATE TRIGGER neg_orden_AFTER_INSERT AFTER INSERT ON ' . $orden
            . ' FOR EACH ROW BEGIN INSERT INTO ' . $hist . ' (orden, estado, user) VALUES (NEW.orden, \'INICIADO\', 1); END'
        );
        db_connect()->query(
            'CREATE TRIGGER neg_orden_AFTER_UPDATE AFTER UPDATE ON ' . $orden
            . ' FOR EACH ROW BEGIN INSERT INTO ' . $hist . ' (orden, estado, user) VALUES (NEW.orden, \'X\', 1); END'
        );
        db_connect()->query(
            'CREATE TRIGGER neg_consolidado_orden_AFTER_INSERT AFTER INSERT ON ' . $pivot
            . ' FOR EACH ROW BEGIN UPDATE ' . $orden . ' SET estado = 11 WHERE orden = NEW.orden; END'
        );
        db_connect()->query(
            'CREATE TRIGGER neg_consolidado_orden_AFTER_DELETE AFTER DELETE ON ' . $pivot
            . ' FOR EACH ROW BEGIN UPDATE ' . $orden . ' SET estado = 1 WHERE orden = OLD.orden; END'
        );
    }

    /**
     * @return list<string>
     */
    private function nombresTriggers(): array
    {
        $rows = db_connect()->query("SELECT name FROM sqlite_master WHERE type = 'trigger'")->getResult();
        $nombres = [];
        foreach ($rows as $row) {
            $nombres[] = (string) $row->name;
        }
        sort($nombres);

        return $nombres;
    }
}
