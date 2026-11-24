<?php

declare(strict_types=1);

use App\Models\OrdenModel;
use App\Services\DashboardService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class DashboardFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testAdminVeIngresosDelMesYPorCobrarEnDestino(): void
    {
        $this->db->table('cla_tipo_producto')->insert(['nombre' => 'Electronicos', 'user_add' => 1]);
        $tipo  = (int) $this->db->insertID();
        $orden = $this->orden(OrdenModel::COMPLETADA, date('Y-m-d H:i:s'), cobroDestino: true);
        $this->db->table('neg_detalle_orden')->insert([
            'orden'            => $orden,
            'tipo_producto'    => $tipo,
            'producto'         => 1,
            'tarifa'           => 10,
            'peso'             => 3,
            'peso_volumetrico' => 5,
            'cambio'           => 7.5,
        ]);
        $this->orden(OrdenModel::CANCELADA, date('Y-m-d H:i:s'));

        $page = $this->withSession($this->admin())->get('dashboard');

        $page->assertOK();
        $page->assertSee('Ingresos ·');
        $this->assertSame(3, substr_count($page->getBody(), '$50.00'), 'Ingresos, ticket y por cobrar usan el peso mayor');
        $page->assertSee('ticket $50.00');
        $this->assertSame(2, substr_count($page->getBody(), 'Q375.00'));
        $page->assertSee('1 guía sin finalizar');
        $page->assertSee('Electronicos');
        $page->assertSee('chartTendencia');
        $page->assertSee('Nuevo Embarque');
        $page->assertSee('Nueva Guía');
        $page->assertSee(site_url('neg/embarque/form'), null);
        $page->assertSee(site_url('neg/orden/form'), null);
    }

    public function testFiltroPorMesMuestraLosIngresosDeEseMes(): void
    {
        $mesPasado = date('Y-m', strtotime(date('Y-m-01') . ' -2 months'));
        $orden     = $this->orden(OrdenModel::COMPLETADA, $mesPasado . '-10 10:00:00');
        $this->db->table('neg_detalle_orden')->insert([
            'orden'            => $orden,
            'tipo_producto'    => 1,
            'producto'         => 1,
            'tarifa'           => 10,
            'peso'             => 2,
            'peso_volumetrico' => 1,
            'cambio'           => 7.5,
        ]);

        $actual = $this->withSession($this->admin())->get('dashboard');
        $actual->assertDontSee('$20.00');

        $filtrado = $this->withSession($this->admin())->get('dashboard?periodo=' . $mesPasado);
        $filtrado->assertSee('$20.00');
        $filtrado->assertSee('Q150.00');
        $filtrado->assertSee('name="periodo" value="' . $mesPasado . '"', null);
    }

    public function testListaGuiasSinMovimientoDesdeSieteDias(): void
    {
        $vieja = $this->orden(OrdenModel::INICIADA, date('Y-m-d H:i:s', strtotime('-20 days')));
        $this->historial($vieja, '-10 days');
        $reciente = $this->orden(OrdenModel::INICIADA, date('Y-m-d H:i:s', strtotime('-20 days')));
        $this->historial($reciente, '-2 days');

        $page = $this->withSession($this->admin())->get('dashboard');

        $page->assertSee('GT-2026-' . $vieja);
        $page->assertDontSee('GT-2026-' . $reciente);
    }

    public function testRolEnviosNoVeDineroNiEtapasDeAdmin(): void
    {
        $enRuta = $this->orden(OrdenModel::COMPLETADA, date('Y-m-d H:i:s', strtotime('-30 days')));
        $this->db->table('neg_orden')->where('orden', $enRuta)->update(['tracking' => OrdenModel::TRACKING_ENVIADA]);
        $this->historial($enRuta, '-9 days');

        $page = $this->withSession($this->envios())->get('dashboard');

        $page->assertOK();
        $page->assertDontSee('Ingresos ·');
        $page->assertDontSee('name="periodo"');
        $page->assertDontSee('Iniciadas');
        $page->assertDontSee('chartTendencia');
        $page->assertDontSee('Nuevo Embarque');
        $page->assertDontSee('Nueva Guía');
        $page->assertSee('En ruta');
        $page->assertSee('GT-2026-' . $enRuta);
    }

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('dashboard')->assertRedirect();
    }

    public function testPeriodoInvalidoOFuturoUsaElMesActual(): void
    {
        $hoy = '2026-10-15 12:00:00';

        $this->assertSame('2026-09', DashboardService::periodo('2026-09', $hoy));
        $this->assertSame('2026-10', DashboardService::periodo('2026-11', $hoy));
        $this->assertSame('2026-10', DashboardService::periodo('2026-13', $hoy));
        $this->assertSame('2026-10', DashboardService::periodo("2026-09' OR 1=1", $hoy));
        $this->assertSame('2026-10', DashboardService::periodo(null, $hoy));
    }

    private function orden(int $estado, string $fecha, bool $cobroDestino = false): int
    {
        $this->db->table('neg_orden')->insert([
            'anio'                 => 2026,
            'origen'               => 'GT',
            'estado'               => $estado,
            'fecha_creado'         => $fecha,
            'cobro_origen_destino' => $cobroDestino ? 1 : 0,
            'user'                 => 1,
        ]);

        return (int) $this->db->insertID();
    }

    private function historial(int $orden, string $hace): void
    {
        $this->db->table('neg_orden_estados')->insert([
            'orden'  => $orden,
            'estado' => 'INICIADO',
            'user'   => 1,
            'fecha'  => date('Y-m-d H:i:s', strtotime($hace)),
        ]);
    }

    private function admin(): array
    {
        return ['session' => true, 'rol' => 1, 'usuario' => 1, 'nombre' => 'Admin', 'cambio' => '7.75'];
    }

    private function envios(): array
    {
        return ['session' => true, 'rol' => 4, 'usuario' => 2, 'nombre' => 'Envios', 'cambio' => '7.75'];
    }
}
