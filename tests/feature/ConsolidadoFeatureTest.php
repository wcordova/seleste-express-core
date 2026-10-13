<?php

declare(strict_types=1);

use App\Models\ConsolidadoModel;
use App\Models\OrdenModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class ConsolidadoFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testRolEnviosNoCreaYSiVeEnRuta(): void
    {
        $no = $this->withSession($this->envios())->get('neg/seguimiento/consolidadoInicializado');
        $no->assertStatus(403);

        $si = $this->withSession($this->envios())->get('neg/seguimiento/consolidadoRecibido');
        $si->assertOK();
        $si->assertSee('en Ruta');
    }

    public function testAsignaDosGuiasDesconsolidaYCierra(): void
    {
        $a = $this->orden(1);
        $b = $this->orden(1);

        $token = $this->tokenFrom('neg/seguimiento/consolidadoInicializado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado', [
            'csrf_test_name' => $token,
        ]);
        $row = model(ConsolidadoModel::class)->orderBy('consolidado', 'DESC')->first();
        $this->assertNotNull($row);
        $this->assertSame(0, (int) $row->estado);

        foreach ([$a, $b] as $orden) {
            $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado);
            $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/asignar', [
                'csrf_test_name' => $token,
                'orden'          => $orden,
            ]);
        }

        $row = model(ConsolidadoModel::class)->find($row->consolidado);
        $this->assertSame(2, (int) $row->cantidad_guias);
        $this->assertSame(1, (int) model(OrdenModel::class)->find($a)->estado);

        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/madre', [
            'csrf_test_name' => $token,
            'orden'          => $a,
        ]);
        $madre = model(ConsolidadoModel::class)->find($row->consolidado);
        $this->assertSame('GT-2026-' . $a . '-CO-' . $row->consolidado, $madre->no_referencia);

        $token = $this->tokenFrom('neg/seguimiento/consolidadoInicializado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/consolidadoInicializado',
            'consolidado'    => $row->consolidado,
            'estado'         => 1,
        ]);
        $token = $this->tokenFrom('neg/seguimiento/consolidadoRecibido', $this->envios());
        $this->withSession($this->envios())->post('neg/seguimiento/consolidado/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/consolidadoRecibido',
            'consolidado'    => $row->consolidado,
            'estado'         => 2,
        ]);
        $this->assertSame(2, (int) model(ConsolidadoModel::class)->find($row->consolidado)->estado);

        foreach ([$a, $b] as $orden) {
            $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado . '/validar');
            $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/desconsolidar', [
                'csrf_test_name' => $token,
                'orden'          => 'GT-2026-' . $orden,
            ]);
        }

        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado . '/validar');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/cerrar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(9, (int) model(ConsolidadoModel::class)->find($row->consolidado)->estado);
        $this->assertSame('El consolidado ha sido cerrado.', session()->getFlashdata('eok'));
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
        return ['session' => true, 'rol' => 1, 'usuario' => 1, 'nombre' => 'Admin', 'cambio' => '7.75'];
    }

    private function envios(): array
    {
        return ['session' => true, 'rol' => 4, 'usuario' => 2, 'nombre' => 'Envios', 'cambio' => '7.75'];
    }

    private function tokenFrom(string $path, ?array $session = null): string
    {
        $page = $this->withSession($session ?? $this->admin())->get($path);
        $page->assertOK();
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $page->getBody(), $m));

        return $m[1];
    }
}
