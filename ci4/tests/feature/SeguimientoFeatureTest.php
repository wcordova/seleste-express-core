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
            'estado'         => 2,
        ]);
        $this->assertSame(2, (int) model(OrdenModel::class)->find($id)->estado);
        $this->assertSame('La orden ha sido Enviada', session()->getFlashdata('eok'));

        $token = $this->tokenFrom('neg/seguimiento/enviadas');
        $this->withSession($this->envios())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/enviadas',
            'orden'          => (string) $id,
            'estado'         => 3,
        ]);
        $this->assertSame(3, (int) model(OrdenModel::class)->find($id)->estado);

        $token = $this->tokenFrom('neg/seguimiento/recibidas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/recibidas',
            'orden'          => (string) $id,
            'estado'         => 2,
            'regresa'        => '1',
        ]);
        $this->assertSame(2, (int) model(OrdenModel::class)->find($id)->estado);
        $this->assertSame('La orden ha regresado a estado: Enviada', session()->getFlashdata('eok'));

        $token = $this->tokenFrom('neg/seguimiento/enviadas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/enviadas',
            'orden'          => (string) $id,
            'estado'         => 1,
            'regresa'        => '1',
        ]);
        $this->assertSame(1, (int) model(OrdenModel::class)->find($id)->estado);
    }

    public function testCodigoAjenoNoCambiaEstado(): void
    {
        $id = $this->orden(2);
        $token = $this->tokenFrom('neg/seguimiento/pendientes');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => 'GT-2026-' . $id,
            'estado'         => 2,
        ]);
        $this->assertSame(2, (int) model(OrdenModel::class)->find($id)->estado);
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
            'estado'         => 2,
        ]);
        $this->assertSame(1, (int) model(OrdenModel::class)->find($id)->estado);
    }

    private function orden(int $estado): int
    {
        $this->db->table('neg_orden')->insert([
            'anio'   => 2026,
            'origen' => 'GT',
            'estado' => $estado,
            'user'   => 1,
        ]);

        return (int) $this->db->insertID();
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
