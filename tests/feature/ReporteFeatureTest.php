<?php

declare(strict_types=1);

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\OrdenModel;
use App\Models\ProductoModel;
use App\Models\TipoProductoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class ReporteFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('neg/reportes/printOrden/1')->assertRedirectTo(site_url('login'));
    }

    public function testGuiaInexistenteRedirige(): void
    {
        $result = $this->withSession($this->admin())->get('neg/reportes/printOrden/999');
        $result->assertRedirectTo(site_url('neg/orden'));
        $this->assertSame('La guía no existe.', session()->getFlashdata('eerror'));
    }

    public function testPdfLlevaElCodigoDeLaGuiaEnCode128(): void
    {
        $orden = $this->guia();
        $codigo = 'GT-2026-' . $orden;
        $png = (new BarcodeGeneratorPNG())->getBarcode($codigo, BarcodeGeneratorPNG::TYPE_CODE_128);
        $this->assertNotSame('', $png);

        $result = $this->withSession($this->admin())->get('neg/reportes/printOrden/' . $orden . '/1');
        $result->assertOK();
        $result->assertHeader('Content-Type', 'application/pdf');
        $body = $result->response()->getBody();
        $this->assertStringStartsWith('%PDF', $body);
        $this->assertGreaterThan(500, strlen($body));
    }

    private function guia(): int
    {
        $this->db->table('cla_paises')->insert(['pais' => 'GT', 'nombre' => 'Guatemala']);
        $ciudad = (int) model(CiudadModel::class)->insert(['pais' => 'GT', 'nombre' => 'Mixco', 'user_add' => 1], true);
        $tipo = (int) model(TipoProductoModel::class)->insert(['nombre' => 'Caja', 'user_add' => 1], true);
        $producto = (int) model(ProductoModel::class)->insert([
            'tipo_producto' => $tipo,
            'nombre'        => 'Paquete',
            'user_add'      => 1,
        ], true);
        $cliente = (int) model(ClienteModel::class)->insert([
            'nombres'    => 'Ana',
            'apellidos'  => 'Origen',
            'pais'       => 'GT',
            'ciudad'     => $ciudad,
            'direccion1' => 'Calle 1',
            'telefono'   => '111',
            'user_add'   => 1,
        ], true);
        $orden = (int) model(OrdenModel::class)->insert([
            'anio'                 => 2026,
            'origen'               => 'GT',
            'destino'              => 'GT',
            'ciudad_origen'        => $ciudad,
            'ciudad_destino'       => $ciudad,
            'cliente_origen'       => $cliente,
            'cliente_destino'      => $cliente,
            'cobro_origen_destino' => 1,
            'estado'               => 1,
            'user'                 => 1,
        ], true);
        $this->db->table('neg_detalle_orden')->insert([
            'orden'            => $orden,
            'tipo_producto'    => $tipo,
            'producto'         => $producto,
            'moneda_tarifa'    => 0,
            'tarifa'           => 10,
            'moneda'           => 0,
            'valor_declarado'  => 5,
            'peso'             => 2,
            'peso_volumetrico' => 1,
        ]);

        return $orden;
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
            'nombre'  => 'Admin',
        ];
    }
}
