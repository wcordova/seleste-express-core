<?php

declare(strict_types=1);

use App\Models\OrdenModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class SeguimientoFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('neg/seguimiento/pendientes')->assertRedirectTo(site_url('login'));
    }

    public function testRolEnviosNoVePendientesYSiVeEnRuta(): void
    {
        $no = $this->withSession($this->envios())->get('neg/seguimiento/pendientes');
        $no->assertStatus(403);

        $si = $this->withSession($this->envios())->get('neg/seguimiento/enviadas');
        $si->assertOK();
        $si->assertSee('Enviadas');
    }

    public function testMenuSeguimientoApuntaACi4(): void
    {
        $body = html_entity_decode(
            $this->withSession($this->admin())->get('dashboard')->response()->getBody(),
            ENT_QUOTES | ENT_HTML5
        );
        $this->assertStringContainsString('/neg/seguimiento/pendientes', $body);
        $this->assertStringContainsString('/neg/seguimiento/enviadas', $body);
        $this->assertStringContainsString('/neg/seguimiento/recibidas', $body);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/pendientes', $body);
        $this->assertStringContainsString('/neg/seguimiento/consolidadoInicializado', $body);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/consolidadoInicializado', $body);
    }

    public function testAvanzaYRegresaConCodigoDeBarra(): void
    {
        $id = $this->orden(1);
        $this->assertSame($id, OrdenModel::idDesdeCodigo('GT-2026-' . $id));

        $token = $this->tokenFrom('neg/seguimiento/pendientes');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => 'GT-2026-' . $id,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
        ]);
        $enviada = model(OrdenModel::class)->find($id);
        $this->assertSame(OrdenModel::COMPLETADA, (int) $enviada->estado);
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, (int) $enviada->tracking);
        $this->assertSame('La orden ha sido Enviada', session()->getFlashdata('eok'));
        $this->assertSame('ENVIADO', $this->ultimoHistorial($id));

        $token = $this->tokenFrom('neg/seguimiento/enviadas');
        $this->withSession($this->envios())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/enviadas',
            'orden'          => (string) $id,
            'tracking'       => OrdenModel::TRACKING_RECIBIDA,
        ]);
        $this->assertSame(OrdenModel::TRACKING_RECIBIDA, (int) model(OrdenModel::class)->find($id)->tracking);
        $this->assertSame('RECIBIDO', $this->ultimoHistorial($id));

        $token = $this->tokenFrom('neg/seguimiento/recibidas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/recibidas',
            'orden'          => (string) $id,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
            'regresa'        => '1',
        ]);
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, (int) model(OrdenModel::class)->find($id)->tracking);
        $this->assertSame('La orden ha regresado a estado: Enviada', session()->getFlashdata('eok'));

        $token = $this->tokenFrom('neg/seguimiento/enviadas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/enviadas',
            'orden'          => (string) $id,
            'tracking'       => 0,
            'regresa'        => '1',
        ]);
        $devuelta = model(OrdenModel::class)->find($id);
        $this->assertSame(OrdenModel::COMPLETADA, (int) $devuelta->estado);
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, OrdenModel::trackingDe($devuelta));
        $this->assertSame('No se actualizo la orden.', session()->getFlashdata('eerror'));
    }

    public function testCodigoAjenoNoCambiaEstado(): void
    {
        $id = $this->orden(OrdenModel::COMPLETADA, OrdenModel::TRACKING_ENVIADA);
        $token = $this->tokenFrom('neg/seguimiento/pendientes');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => 'GT-2026-' . $id,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
        ]);
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, (int) model(OrdenModel::class)->find($id)->tracking);
        $this->assertSame('Orden no encontrada', session()->getFlashdata('eerror'));
    }

    public function testEnviosNoEnviaUnaPendiente(): void
    {
        $id = $this->orden(1);
        $token = $this->tokenFrom('neg/seguimiento/enviadas', $this->envios());
        $this->withSession($this->envios())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => (string) $id,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
        ]);
        $this->assertNull(OrdenModel::trackingDe(model(OrdenModel::class)->find($id)));
    }

    public function testNoCancelaSiTieneTrackingOConsolidado(): void
    {
        $enviada = $this->orden(OrdenModel::COMPLETADA, OrdenModel::TRACKING_ENVIADA);
        $token = $this->tokenFrom('neg/orden/form');
        $this->withSession($this->admin())->post('neg/orden/' . $enviada . '/cancelar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(OrdenModel::COMPLETADA, (int) model(OrdenModel::class)->find($enviada)->estado);
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));

        $consolidada = $this->orden(OrdenModel::COMPLETADA);
        $this->db->table('neg_orden')->where('orden', $consolidada)->update(['consolidado' => 4]);
        $token = $this->tokenFrom('neg/orden/form');
        $this->withSession($this->admin())->post('neg/orden/' . $consolidada . '/cancelar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(OrdenModel::COMPLETADA, (int) model(OrdenModel::class)->find($consolidada)->estado);
    }

    public function testNoSaltaPasosDeTracking(): void
    {
        $id = $this->orden(OrdenModel::COMPLETADA);
        $token = $this->tokenFrom('neg/seguimiento/pendientes');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => (string) $id,
            'tracking'       => OrdenModel::TRACKING_FINALIZADA,
        ]);
        $this->assertNull(OrdenModel::trackingDe(model(OrdenModel::class)->find($id)));
        $this->assertSame('No se actualizo la orden.', session()->getFlashdata('eerror'));
    }

    private function orden(int $estado, ?int $tracking = null): int
    {
        $this->db->table('neg_orden')->insert([
            'anio'     => 2026,
            'origen'   => 'GT',
            'estado'   => $estado,
            'tracking' => $tracking,
            'user'     => 1,
        ]);

        return (int) $this->db->insertID();
    }

    private function ultimoHistorial(int $orden): string
    {
        $row = $this->db->table('neg_orden_estados')
            ->where('orden', $orden)
            ->orderBy('orden_estado', 'DESC')
            ->get()
            ->getRow();

        return (string) $row->estado;
    }

    private function admin(): array
    {
        return [
            'session' => true,
            'rol'     => 1,
            'usuario' => 1,
            'nombre'  => 'Admin',
            'cambio'  => '7.75',
        ];
    }

    private function envios(): array
    {
        return [
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
            'cambio'  => '7.75',
        ];
    }

    private function tokenFrom(string $path, ?array $session = null): string
    {
        $page = $this->withSession($session ?? $this->admin())->get($path);
        $page->assertOK();
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $page->getBody(), $m));

        return $m[1];
    }
}
