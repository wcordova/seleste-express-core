<?php

declare(strict_types=1);

use App\Models\CiudadModel;
use App\Models\ProductoModel;
use App\Models\TarifaModel;
use App\Models\TipoProductoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class ClaFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testSinSesionRedirigeAlLogin(): void
    {
        foreach (['cla/tipo_producto', 'cla/productos', 'cla/paises', 'cla/tarifas'] as $path) {
            $this->get($path)->assertRedirectTo(site_url('login'));
        }
    }

    public function testRolNoAdminRecibe403(): void
    {
        $session = [
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
        ];

        foreach (['cla/tipo_producto', 'cla/productos', 'cla/paises', 'cla/tarifas', 'cla/ciudades/US'] as $path) {
            $result = $this->withSession($session)->get($path);
            $result->assertStatus(403);
            $result->assertSee('No tiene permiso');
        }
    }

    public function testMenuClasificadoresApuntaACi4(): void
    {
        $dash = $this->withSession($this->admin())->get('dashboard');
        $body = html_entity_decode($dash->response()->getBody(), ENT_QUOTES | ENT_HTML5);
        $this->assertStringContainsString('/cla/tipo_producto', $body);
        $this->assertStringContainsString('/cla/productos', $body);
        $this->assertStringContainsString('/cla/paises', $body);
        $this->assertStringContainsString('/cla/tarifas', $body);
        $this->assertStringNotContainsString('index.php/cla/tipo_producto', $body);
        $this->assertStringContainsString('/core/cliente', $body);
        $this->assertStringNotContainsString('index.php/core/cliente', $body);
        $this->assertStringContainsString('/neg/embarque', $body);
        $this->assertStringNotContainsString('index.php/neg/embarque', $body);
    }

    public function testCrearTipoRechazaNombreVacio(): void
    {
        $token  = $this->tokenFrom('cla/tipo_producto/form');
        $result = $this->withSession($this->admin())->post('cla/tipo_producto', [
            'csrf_test_name' => $token,
            'nombre'         => '',
        ]);
        $result->assertRedirect();
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));
    }

    public function testAltaDeProductoTarifaYCiudadesPorPais(): void
    {
        $token = $this->tokenFrom('cla/tipo_producto/form');
        $this->withSession($this->admin())->post('cla/tipo_producto', [
            'csrf_test_name' => $token,
            'nombre'         => 'E4 Medicamento',
        ])->assertRedirectTo(site_url('cla/tipo_producto/form'));
        $this->assertSame('Registro creado satisfactoriamente', session()->getFlashdata('eok'));

        $tipo = model(TipoProductoModel::class)->where('nombre', 'E4 Medicamento')->first();
        $this->assertNotNull($tipo);

        $token = $this->tokenFrom('cla/productos/form');
        $this->withSession($this->admin())->post('cla/productos', [
            'csrf_test_name' => $token,
            'tipo_producto'  => $tipo->tipo_producto,
            'nombre'         => 'E4 Otro',
            'descripcion'    => 'no se tarifa',
        ])->assertRedirectTo(site_url('cla/productos/form'));

        $token = $this->tokenFrom('cla/productos/form');
        $this->withSession($this->admin())->post('cla/productos', [
            'csrf_test_name' => $token,
            'tipo_producto'  => $tipo->tipo_producto,
            'nombre'         => 'E4 Blister',
            'descripcion'    => 'pastillas',
        ])->assertRedirectTo(site_url('cla/productos/form'));

        $producto = model(ProductoModel::class)->where('nombre', 'E4 Blister')->first();
        $this->assertNotNull($producto);
        $this->assertNotSame((int) $producto->producto, 1);

        $this->crearPais('US', 'United States');
        $this->crearPais('GT', 'Guatemala');

        $miami = model(CiudadModel::class)->insert([
            'pais'     => 'US',
            'nombre'   => 'Miami',
            'inactivo' => 0,
            'user_add' => 1,
        ]);
        $guate = model(CiudadModel::class)->insert([
            'pais'     => 'GT',
            'nombre'   => 'Guatemala City',
            'inactivo' => 0,
            'user_add' => 1,
        ]);

        $us = $this->withSession($this->admin())->get('cla/ciudades/US');
        $us->assertOK();
        $nombres = array_column(json_decode($us->getJSON(), true), 'nombre');
        $this->assertContains('Miami', $nombres);
        $this->assertNotContains('Guatemala City', $nombres);

        $porTipo = $this->withSession($this->admin())->get('cla/productos/tipo/' . $tipo->tipo_producto);
        $porTipo->assertOK();
        $productos = array_column(json_decode($porTipo->getJSON(), true), 'nombre');
        $this->assertContains('E4 Blister', $productos);

        $token = $this->tokenFrom('cla/tarifas/form');
        $this->withSession($this->admin())->post('cla/tarifas', [
            'csrf_test_name' => $token,
            'pais'           => 'US',
            'ciudad'         => $miami,
            'tipo_producto'  => $tipo->tipo_producto,
            'producto'       => $producto->producto,
            'monto'          => '5.50',
            'descripcion'    => 'Tarifa Miami',
        ])->assertRedirectTo(site_url('cla/tarifas/form'));

        $token = $this->tokenFrom('cla/tarifas/form');
        $this->withSession($this->admin())->post('cla/tarifas', [
            'csrf_test_name' => $token,
            'pais'           => 'GT',
            'ciudad'         => $guate,
            'tipo_producto'  => $tipo->tipo_producto,
            'producto'       => $producto->producto,
            'monto'          => '3.25',
            'descripcion'    => 'Tarifa GT',
        ])->assertRedirectTo(site_url('cla/tarifas/form'));

        $lista = $this->withSession($this->admin())->get('cla/tarifas');
        $lista->assertOK();
        $lista->assertSee('Listado de tarifas');
        $lista->assertSee('$5.50');
        $lista->assertSee('$3.25');
        $lista->assertSee('Miami');
        $lista->assertSee('Guatemala City');

        $tarifa = model(TarifaModel::class)->where('descripcion', 'Tarifa Miami')->first();
        $this->assertNotNull($tarifa);
        $this->assertNotSame((int) $tarifa->tarifa, (int) $producto->producto);

        $token = $this->tokenFrom('cla/tarifas/form/' . $tarifa->tarifa);
        $this->withSession($this->admin())->post('cla/tarifas/' . $tarifa->tarifa, [
            'csrf_test_name' => $token,
            'pais'           => 'US',
            'ciudad'         => $miami,
            'tipo_producto'  => $tipo->tipo_producto,
            'producto'       => $producto->producto,
            'monto'          => '6.00',
            'descripcion'    => 'Tarifa Miami',
            'inactivo'       => '0',
        ])->assertRedirectTo(site_url('cla/tarifas/form/' . $tarifa->tarifa));

        $this->withSession($this->admin())->get('cla/tipo_producto')->assertSee('E4 Medicamento');
        $this->withSession($this->admin())->get('cla/productos')->assertSee('E4 Blister');
        $this->withSession($this->admin())->get('cla/paises')->assertSee('United States');
    }

    public function testCiudadCambiaDeEstadoSinBorrarElRegistro(): void
    {
        $this->crearPais('GT', 'Guatemala');
        $id = model(CiudadModel::class)->insert([
            'pais'     => 'GT',
            'nombre'   => 'Mixco',
            'inactivo' => 0,
            'user_add' => 1,
        ]);

        $token = $this->tokenFrom('cla/paises/form/GT');
        $off   = $this->withSession($this->admin())->post('cla/ciudades/' . $id . '/estado', [
            'csrf_test_name' => $token,
        ]);
        $off->assertOK();
        $off->assertJSONFragment(['ok' => true, 'inactivo' => 1]);
        $this->assertSame(1, (int) model(CiudadModel::class)->find($id)->inactivo);

        $token = json_decode($off->getJSON(), true)['csrf'];
        $on    = $this->withSession($this->admin())->post('cla/ciudades/' . $id . '/estado', [
            'csrf_test_name' => $token,
        ]);
        $on->assertJSONFragment(['ok' => true, 'inactivo' => 0]);
    }

    private function crearPais(string $codigo, string $nombre): void
    {
        $token = $this->tokenFrom('cla/paises/form');
        $this->withSession($this->admin())->post('cla/paises', [
            'csrf_test_name' => $token,
            'pais'           => $codigo,
            'nombre'         => $nombre,
        ])->assertRedirectTo(site_url('cla/paises/form'));
    }

    /**
     * @return array<string, mixed>
     */
    private function admin(): array
    {
        return [
            'session' => true,
            'rol'     => 1,
            'usuario' => 1,
            'nombre'  => 'Ana Prueba',
            'email'   => 'ana@example.com',
            'cambio'  => '7.80',
        ];
    }

    private function tokenFrom(string $path): string
    {
        $page = $this->withSession($this->admin())->get($path);
        $page->assertOK();
        $body = $page->response()->getBody();
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $body, $m));

        return $m[1];
    }
}
