<?php

declare(strict_types=1);

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\OrdenModel;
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
final class OrdenFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('neg/orden')->assertRedirectTo(site_url('login'));
    }

    public function testRolNoAdminRecibe403(): void
    {
        $result = $this->withSession([
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
        ])->get('neg/orden');
        $result->assertStatus(403);
        $result->assertSee('No tiene permiso');
    }

    public function testMenuIniciadasApuntaACi4(): void
    {
        $body = html_entity_decode(
            $this->withSession($this->admin())->get('dashboard')->response()->getBody(),
            ENT_QUOTES | ENT_HTML5
        );
        $this->assertStringContainsString('/neg/orden', $body);
        $this->assertStringNotContainsString('index.php/neg/orden"', $body);
        $this->assertStringContainsString('/neg/seguimiento/consolidadoInicializado', $body);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/consolidadoInicializado', $body);
    }

    public function testAltaRechazaEncabezadoVacioYNoDejaClientes(): void
    {
        $antes = model(ClienteModel::class)->countAllResults();
        $token = $this->tokenFrom('neg/orden/form');
        $alta  = $this->withSession($this->admin())->post('neg/orden', [
            'csrf_test_name' => $token,
            'origen_nombres' => '',
        ]);
        $alta->assertRedirect();
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));
        $this->assertSame($antes, model(ClienteModel::class)->countAllResults());
    }

    public function testCrearDetalleCompletarYCancelar(): void
    {
        $geo = $this->geografia();
        $token = $this->tokenFrom('neg/orden/form');
        $creado = $this->withSession($this->admin())->post('neg/orden', $this->encabezado($token, $geo));
        $orden = model(OrdenModel::class)->orderBy('orden', 'DESC')->first();
        $this->assertNotNull($orden);
        $this->assertSame(0, (int) $orden->estado);
        $this->assertSame($geo['embarque'], (int) $orden->embarque);
        $creado->assertRedirectTo(site_url('neg/orden/form/' . $orden->orden . '?paso=2'));
        $this->assertSame('Datos registrados con éxito.', session()->getFlashdata('eok'));

        $clientes = model(ClienteModel::class)->whereIn('cliente', [(int) $orden->cliente_origen, (int) $orden->cliente_destino])->findAll();
        $this->assertCount(2, $clientes);

        $this->db->table('cla_tipo_cambio')->where('tipo_cambio', 1)->update(['cambio' => '8.00']);
        $token = $this->tokenFrom('neg/orden/form/' . $orden->orden . '?paso=2');
        $this->withSession(array_merge($this->admin(), ['cambio' => '4']))->post('neg/orden/' . $orden->orden . '/detalle', [
            'csrf_test_name'    => $token,
            'tipo_producto'     => $geo['tipo'],
            'producto'          => $geo['producto'],
            'moneda_tarifa'     => 1,
            'tarifa'            => 16,
            'moneda'            => 0,
            'valor_declarado'   => 10,
            'peso'              => 2,
            'largo'             => 10,
            'ancho'             => 10,
            'alto'              => 14,
            'unidad_medida'     => 'in',
            'descripcion'       => 'Caja E7',
            'envios_domesticos' => 0,
        ]);
        $item = model(OrdenModel::class)->detalle((int) $orden->orden)[0];
        $this->assertSame('2.00', number_format((float) $item->tarifa, 2, '.', ''));
        $this->assertSame(0, (int) $item->moneda_tarifa);
        $this->assertSame(11.0, (float) $item->peso_volumetrico);

        $resumen = $this->withSession($this->admin())->get('neg/orden/form/' . $orden->orden . '?paso=3');
        $resumen->assertSee('Guatemala → Estados Unidos');
        $resumen->assertSee('Miami, Estados Unidos');
        $resumen->assertSee('<th class="text-end fs-5">$ 22.00</th>', null);
        $resumen->assertSee('Embarque E7');
        $resumen->assertSee('data-confirmar-titulo="¿Completar la guía #' . $orden->orden . '?"', null);
        $resumen->assertSee('1 ítem · &lt;b&gt;$ 22.00&lt;/b&gt;', null);

        $ficha = model(OrdenModel::class)->ficha((int) $orden->orden);
        $de    = model(ClienteModel::class)->ficha((int) $orden->cliente_origen);
        $para  = model(ClienteModel::class)->ficha((int) $orden->cliente_destino);
        $de->ciudad_nombre    = (string) ($ficha->ciudad_origen_nombre ?? '');
        $de->pais_nombre      = 'Guatemala';
        $para->ciudad_nombre  = (string) ($ficha->ciudad_destino_nombre ?? '');
        $para->pais_nombre    = 'Estados Unidos';
        $datos = [
            'orden' => $orden->orden, 'datosOrden' => $ficha, 'codigo' => 'GT-X', 'barCode' => '', 'embarque' => null,
            'de' => $de,
            'para' => $para,
            'detalle' => model(OrdenModel::class)->detalle((int) $orden->orden),
        ];
        $guia = view('neg/orden/guia', $datos);
        $this->assertStringContainsString('El destinatario paga $22.00 al recibir.', $guia);
        $this->assertStringContainsString('10 × 10 × 14 in', $guia);
        $etiqueta = view('neg/orden/print', $datos);
        $this->assertStringContainsString('11.00 lb', $etiqueta);
        $this->assertStringNotContainsString('$', $etiqueta);

        $pdf = $this->withSession($this->admin())->get('neg/reportes/printOrden/' . $orden->orden);
        $pdf->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('/MediaBox [0.000 0.000 141.000 566.920]', $pdf->getBody());
        $pdf = $this->withSession($this->admin())->get('neg/reportes/printOrden/' . $orden->orden . '/1');
        $this->assertStringContainsString('/MediaBox [0.000 0.000 612.000 792.000]', $pdf->getBody());

        $tarifa = $this->withSession($this->admin())->get('neg/orden/tarifa/' . $geo['producto'] . '/US');
        $tarifa->assertOK();
        $this->assertEquals(15.0, json_decode($tarifa->getJSON(), true)['monto']);

        $coinciden = $this->withSession($this->admin())->get('neg/orden/clientes?nombres=Ana&apellidos=Origen&pais=GT');
        $nombres   = array_column(json_decode($coinciden->getJSON(), true), 'nombres');
        $this->assertContains('Ana', $nombres);

        $token = $this->tokenFrom('neg/orden/form/' . $orden->orden . '?paso=3');
        $this->withSession($this->admin())->post('neg/orden/' . $orden->orden . '/completar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(1, (int) model(OrdenModel::class)->find($orden->orden)->estado);

        foreach (['', '?paso=1', '?paso=2'] as $paso) {
            $this->withSession($this->admin())->get('neg/orden/form/' . $orden->orden . $paso)
                ->assertRedirectTo(site_url('neg/orden/form/' . $orden->orden . '?paso=3'));
        }
        $soloLectura = $this->withSession($this->admin())->get('neg/orden/form/' . $orden->orden . '?paso=3');
        $soloLectura->assertSee('Volver al listado');
        $soloLectura->assertDontSee('Completar guía');
        $soloLectura->assertDontSee('Editar ítems');

        $lista = $this->withSession($this->admin())->get('neg/orden');
        $lista->assertSee('Ana Origen');
        $lista->assertSee('Completada');

        $token = $this->tokenFrom('neg/orden');
        $this->withSession($this->admin())->post('neg/orden/' . $orden->orden . '/cancelar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(3, (int) model(OrdenModel::class)->find($orden->orden)->estado);
        $historial = array_column(
            $this->db->table('neg_orden_estados')->where('orden', $orden->orden)->orderBy('orden_estado', 'ASC')->get()->getResult(),
            'estado'
        );
        $this->assertSame(['INICIADO', 'COMPLETADO', 'CANCELADO'], $historial);
        $fuera = $this->withSession($this->admin())->get('neg/orden');
        $fuera->assertDontSee('Ana Origen');
    }

    public function testPasoUnoListaClientesPorPais(): void
    {
        $this->geografia();
        $base = ['pais' => 'GT', 'direccion1' => 'Zona 1', 'user_add' => 1];
        model(ClienteModel::class)->insert($base + ['nombres' => 'Ana', 'apellidos' => 'Mixco', 'telefono' => '5550101']);
        model(ClienteModel::class)->insert($base + ['nombres' => 'Beto', 'apellidos' => 'Mixco']);
        model(ClienteModel::class)->insert($base + ['nombres' => 'Ana', 'apellidos' => 'Antigua']);
        model(ClienteModel::class)->insert($base + ['nombres' => 'Ana', 'apellidos' => 'Inactiva', 'inactivo' => 1]);
        model(ClienteModel::class)->insert([
            'pais'       => 'US',
            'direccion1' => 'Main St',
            'nombres'    => 'Luis',
            'apellidos'  => 'Miami',
            'user_add'   => 1,
        ]);

        $todos = json_decode($this->withSession($this->admin())->get('neg/orden/clientes?pais=GT')->getJSON(), true);
        $this->assertSame(
            ['Ana Antigua', 'Ana Mixco', 'Beto Mixco'],
            array_map(static fn ($c) => $c['nombres'] . ' ' . $c['apellidos'], $todos),
        );

        $filtrado = json_decode($this->withSession($this->admin())->get('neg/orden/clientes?pais=GT&q=ana+mix')->getJSON(), true);
        $this->assertCount(1, $filtrado);
        $this->assertSame('5550101', $filtrado[0]['telefono']);

        $porTelefono = json_decode($this->withSession($this->admin())->get('neg/orden/clientes?pais=GT&q=0101')->getJSON(), true);
        $this->assertSame('Ana', $porTelefono[0]['nombres']);

        $us = json_decode($this->withSession($this->admin())->get('neg/orden/clientes?pais=US')->getJSON(), true);
        $this->assertSame(['Luis Miami'], array_map(static fn ($c) => $c['nombres'] . ' ' . $c['apellidos'], $us));

        $form = $this->withSession($this->admin())->get('neg/orden/form');
        $form->assertOK();
        $form->assertSee('name="origen_pais"', null);
        $form->assertSee('name="destino_pais"', null);
        $this->assertMatchesRegularExpression('/id="origen_pais".*?<option value="GT" selected>/s', $form->getBody());
        $this->assertMatchesRegularExpression('/id="destino_pais".*?<option value="US" selected>/s', $form->getBody());
        $form->assertSee('Crear cliente nuevo');
        $form->assertSee('Departamento del envío');
    }

    public function testEnvioDeUsAGt(): void
    {
        $geo = $this->geografia();
        $datos = array_merge($this->encabezado($this->tokenFrom('neg/orden/form'), $geo), [
            'origen_pais'    => 'US',
            'origen_ciudad'  => $geo['us'],
            'destino_pais'   => 'GT',
            'destino_ciudad' => $geo['gt'],
        ]);
        $this->withSession($this->admin())->post('neg/orden', $datos);

        $orden = model(OrdenModel::class)->orderBy('orden', 'DESC')->first();
        $this->assertNotNull($orden);
        $this->assertSame(['US', 'GT'], [$orden->origen, $orden->destino]);
        $this->assertSame('US', model(ClienteModel::class)->find((int) $orden->cliente_origen)->pais);
        $this->assertSame('GT', model(ClienteModel::class)->find((int) $orden->cliente_destino)->pais);

        $form = $this->withSession($this->admin())->get('neg/orden/form/' . $orden->orden . '?paso=1');
        $form->assertSee('<option value="US" selected>Estados Unidos</option>', null);
    }

    public function testRechazaMismoPaisYCiudadDeOtroPais(): void
    {
        $geo   = $this->geografia();
        $antes = model(OrdenModel::class)->countAllResults();

        $this->withSession($this->admin())->post('neg/orden', array_merge(
            $this->encabezado($this->tokenFrom('neg/orden/form'), $geo),
            ['origen_pais' => 'GT', 'destino_pais' => 'GT', 'destino_ciudad' => $geo['gt']],
        ));
        $this->assertStringContainsString('distintos', (string) session()->getFlashdata('eerror'));

        $this->withSession($this->admin())->post('neg/orden', array_merge(
            $this->encabezado($this->tokenFrom('neg/orden/form'), $geo),
            ['origen_pais' => 'US', 'destino_pais' => 'GT'],
        ));
        $this->assertStringContainsString('no pertenece a US', (string) session()->getFlashdata('eerror'));

        $this->assertSame($antes, model(OrdenModel::class)->countAllResults());
    }

    public function testQuetzalesSinCambioNoGuardanDetalle(): void
    {
        $geo   = $this->geografia();
        $token = $this->tokenFrom('neg/orden/form');
        $this->withSession($this->admin())->post('neg/orden', $this->encabezado($token, $geo));
        $orden = model(OrdenModel::class)->orderBy('orden', 'DESC')->first();

        $this->db->table('cla_tipo_cambio')->where('tipo_cambio', 1)->update(['cambio' => '0']);
        $token = $this->tokenFrom('neg/orden/form/' . $orden->orden . '?paso=2');
        $this->withSession(array_merge($this->admin(), ['cambio' => '9']))->post('neg/orden/' . $orden->orden . '/detalle', [
            'csrf_test_name'    => $token,
            'tipo_producto'     => $geo['tipo'],
            'producto'          => $geo['producto'],
            'moneda_tarifa'     => 1,
            'tarifa'            => 16,
            'moneda'            => 0,
            'valor_declarado'   => 10,
            'peso'              => 1,
            'largo'             => 1,
            'ancho'             => 1,
            'alto'              => 1,
            'descripcion'       => 'No debe',
            'envios_domesticos' => 0,
        ]);
        $this->assertSame([], model(OrdenModel::class)->detalle((int) $orden->orden));
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));
    }

    /**
     * @return array{gt: int, us: int, tipo: int, producto: int, embarque: int}
     */
    public function testPuedeCrearTipoProductoDesdeAgregarItem(): void
    {
        $token = $this->tokenFrom('neg/orden/form');
        $creado = $this->withSession($this->admin())->post('neg/orden/tipo-producto', [
            'csrf_test_name' => $token,
            'nombre'         => 'Ropa nueva',
        ]);
        $creado->assertOK();
        $json = json_decode($creado->getJSON(), true);
        $this->assertTrue($json['ok']);
        $this->assertFalse($json['existente']);
        $this->assertSame('Ropa nueva', $json['nombre']);
        $this->assertGreaterThan(0, (int) $json['tipo_producto']);

        $row = model(TipoProductoModel::class)->find((int) $json['tipo_producto']);
        $this->assertNotNull($row);
        $this->assertSame('Ropa nueva', (string) $row->nombre);

        $otra = $this->withSession($this->admin())->post('neg/orden/tipo-producto', [
            'csrf_test_name' => $json['csrf'],
            'nombre'         => 'Ropa nueva',
        ]);
        $otra->assertOK();
        $dup = json_decode($otra->getJSON(), true);
        $this->assertTrue($dup['ok']);
        $this->assertTrue($dup['existente']);
        $this->assertSame((int) $json['tipo_producto'], (int) $dup['tipo_producto']);
    }

    private function geografia(): array
    {
        $this->db->table('cla_paises')->insertBatch([
            ['pais' => 'GT', 'nombre' => 'Guatemala'],
            ['pais' => 'US', 'nombre' => 'Estados Unidos'],
        ]);
        $gt = (int) model(CiudadModel::class)->insert(['pais' => 'GT', 'nombre' => 'Mixco', 'user_add' => 1], true);
        $us = (int) model(CiudadModel::class)->insert(['pais' => 'US', 'nombre' => 'Miami', 'user_add' => 1], true);
        $tipo = (int) model(TipoProductoModel::class)->insert(['nombre' => 'Caja', 'user_add' => 1], true);
        $producto = (int) model(ProductoModel::class)->insert([
            'tipo_producto' => $tipo,
            'nombre'        => 'Paquete',
            'user_add'      => 1,
        ], true);
        model(TarifaModel::class)->insert([
            'tipo_producto' => $tipo,
            'producto'      => $producto,
            'pais'          => 'US',
            'monto'         => 15,
            'user_add'      => 1,
        ]);
        $this->db->table('neg_embarque')->insert([
            'descripcion' => 'Embarque E7',
            'estado'      => 0,
            'user_add'    => 1,
        ]);
        $embarque = (int) $this->db->insertID();

        return [
            'gt'       => $gt,
            'us'       => $us,
            'tipo'     => $tipo,
            'producto' => $producto,
            'embarque' => $embarque,
        ];
    }

    /**
     * @param array{gt: int, us: int, embarque: int} $geo
     * @return array<string, mixed>
     */
    private function encabezado(string $token, array $geo): array
    {
        return [
            'csrf_test_name'    => $token,
            'origen_nombres'    => 'Ana',
            'origen_apellidos'  => 'Origen',
            'origen_ciudad'     => $geo['gt'],
            'origen_direccion'  => 'Calle 1',
            'origen_telefono'   => '111',
            'origen_correo'     => 'ana@example.invalid',
            'destino_nombres'   => 'Luis',
            'destino_apellidos' => 'Destino',
            'destino_ciudad'    => $geo['us'],
            'destino_direccion' => 'Main 2',
            'destino_telefono'  => '222',
            'destino_correo'    => '',
            'embarque'          => $geo['embarque'],
            'cobro_destino'     => '1',
        ];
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

    private function tokenFrom(string $path): string
    {
        $page = $this->withSession($this->admin())->get($path);
        $page->assertOK();
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $page->getBody(), $m));

        return $m[1];
    }
}
