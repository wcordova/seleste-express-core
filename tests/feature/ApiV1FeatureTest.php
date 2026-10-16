<?php

declare(strict_types=1);

use App\Models\CiudadModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;
use App\Models\ProductoModel;
use App\Models\TarifaModel;
use App\Models\TipoProductoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Api;
use Config\Services;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class ApiV1FeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testLoginDeAdminDevuelveTokenSinAbrirSesionWeb(): void
    {
        $result = $this->api('POST', 'api/v1/auth/login', [
            'username'    => 'ana',
            'password'    => 'secret',
            'dispositivo' => 'phpunit',
        ]);
        $result->assertOK();
        $json = json_decode($result->getJSON(), true);
        $this->assertNotSame('', $json['data']['token']);
        $this->assertSame(1, $json['data']['usuario']['rol']);
        $this->assertSame('7.80', $json['data']['tipo_cambio']['cambio']);
        $this->assertNotTrue(session()->get('session'));

        $hash = hash('sha256', $json['data']['token']);
        $row  = $this->db->table('seg_api_tokens')->where('token_hash', $hash)->get()->getRow();
        $this->assertNotNull($row);
        $this->assertNotSame($json['data']['token'], $row->token_hash);
        $this->assertSame('phpunit', $row->dispositivo);
    }

    public function testCredencialesMalasSon401(): void
    {
        $result = $this->api('POST', 'api/v1/auth/login', [
            'username' => 'ana',
            'password' => 'nope',
        ]);
        $result->assertStatus(401);
    }

    public function testRolAjenoRecibe403EnElLogin(): void
    {
        $this->usuario('otro', 2);
        $result = $this->api('POST', 'api/v1/auth/login', [
            'username' => 'otro',
            'password' => 'secret',
        ]);
        $result->assertStatus(403);
        $this->assertSame(0, $this->db->table('seg_api_tokens')->countAllResults());
    }

    public function testSinTokenEs401YLogoutLoRevoca(): void
    {
        $this->api('GET', 'api/v1/auth/me')->assertStatus(401);

        $token = $this->token();
        $this->api('GET', 'api/v1/auth/me', null, $token)->assertOK();
        $this->api('POST', 'api/v1/auth/logout', [], $token)->assertOK();

        $luego = $this->api('GET', 'api/v1/auth/me', null, $token);
        $luego->assertStatus(401);
        $this->assertStringContainsString('revocado', (string) json_decode($luego->getJSON(), true)['error']);
    }

    public function testRolEnviosRecibe403AlEscribirEmbarques(): void
    {
        $this->usuario('envios', 4);
        $token = $this->token('envios');

        $this->api('GET', 'api/v1/embarques?estado=0', null, $token)->assertOK();
        $this->api('POST', 'api/v1/embarques', ['descripcion' => 'No'], $token)->assertStatus(403);
        $this->api('PUT', 'api/v1/embarques/1', ['descripcion' => 'No'], $token)->assertStatus(403);
        $this->api('POST', 'api/v1/embarques/1/cerrar', [], $token)->assertStatus(403);
    }

    public function testCatalogosClientesOrdenYPdf(): void
    {
        $geo   = $this->geografia();
        $token = $this->token();

        $ciudades = $this->api('GET', 'api/v1/ciudades?pais=GT', null, $token);
        $ciudades->assertOK();
        $this->assertSame('Mixco', json_decode($ciudades->getJSON(), true)['data'][0]['nombre']);
        $this->api('GET', 'api/v1/ciudades', null, $token)->assertStatus(400);

        $tiposUs = $this->api('GET', 'api/v1/tipos-producto?pais=US', null, $token);
        $tiposUs->assertOK();
        $this->assertSame('Caja', json_decode($tiposUs->getJSON(), true)['data'][0]['nombre']);
        $this->assertSame('US', json_decode($tiposUs->getJSON(), true)['data'][0]['pais']);
        $tiposGt = $this->api('GET', 'api/v1/tipos-producto?pais=GT', null, $token);
        $tiposGt->assertOK();
        $this->assertSame([], json_decode($tiposGt->getJSON(), true)['data']);
        $this->api('GET', 'api/v1/tipos-producto', null, $token)->assertStatus(400);
        $productos = $this->api('GET', 'api/v1/productos?tipo=' . $geo['tipo'], null, $token);
        $productos->assertOK();
        $this->assertSame('Paquete', json_decode($productos->getJSON(), true)['data'][0]['nombre']);

        $tarifa = $this->api('GET', 'api/v1/tarifa/' . $geo['producto'] . '/' . $geo['us'], null, $token);
        $tarifa->assertOK();
        $this->assertEquals(15.0, json_decode($tarifa->getJSON(), true)['data']['monto']);

        // Guatemala: la tarifa vale para cualquier ciudad del país.
        model(TarifaModel::class)->insert([
            'tipo_producto' => $geo['tipo'],
            'producto'      => $geo['producto'],
            'pais'          => 'GT',
            'ciudad'        => $geo['gt'],
            'monto'         => 9.5,
            'user_add'      => 1,
        ]);
        $otraGt = (int) model(CiudadModel::class)->insert([
            'pais'    => 'GT',
            'nombre'  => 'Antigua',
            'user_add'=> 1,
        ], true);
        $tarifaGt = $this->api(
            'GET',
            'api/v1/tarifa/' . $geo['producto'] . '/' . $otraGt,
            null,
            $token,
        );
        $tarifaGt->assertOK();
        $this->assertEquals(9.5, json_decode($tarifaGt->getJSON(), true)['data']['monto']);

        $cambio = $this->api('GET', 'api/v1/tipo-cambio', null, $token);
        $this->assertSame('7.80', json_decode($cambio->getJSON(), true)['data']['cambio']);

        $this->api('POST', 'api/v1/clientes', ['nombres' => ''], $token)->assertStatus(422);

        $alta = $this->api('POST', 'api/v1/clientes', [
            'nombres'   => 'Elena',
            'apellidos' => 'Cliente',
            'direccion' => 'Zona 1',
            'pais'      => 'GT',
            'ciudad'    => $geo['gt'],
            'nit'       => 'CF-API',
            'correo'    => 'elena@example.com',
        ], $token);
        $alta->assertStatus(201);
        $clienteId = json_decode($alta->getJSON(), true)['data']['cliente'];

        $busqueda = $this->api('GET', 'api/v1/clientes?q=Elena&pais=GT&page=1', null, $token);
        $busqueda->assertOK();
        $lista = json_decode($busqueda->getJSON(), true);
        $this->assertSame(1, $lista['meta']['total']);
        $this->assertSame($clienteId, $lista['data'][0]['cliente']);

        $orden = $this->api('POST', 'api/v1/ordenes', $this->encabezado($geo), $token);
        $orden->assertStatus(201);
        $ordenId = json_decode($orden->getJSON(), true)['data']['orden'];
        $creada = json_decode($orden->getJSON(), true)['data'];
        $this->assertSame(0, $creada['estado']);
        $this->assertNull($creada['tracking']);
        $this->assertNull($creada['consolidado']);

        $this->db->table('cla_tipo_cambio')->where('tipo_cambio', 1)->update(['cambio' => '8.00']);
        $item = $this->api('POST', 'api/v1/ordenes/' . $ordenId . '/items', [
            'tipo_producto'   => $geo['tipo'],
            'producto'        => $geo['producto'],
            'moneda_tarifa'   => 1,
            'tarifa'          => 16,
            'moneda'          => 0,
            'valor_declarado' => 10,
            'peso'            => 2,
            'largo'           => 10,
            'ancho'           => 10,
            'alto'            => 14,
            'unidad_medida'   => 'in',
            'descripcion'     => 'Caja API',
        ], $token);
        $item->assertStatus(201);
        $guardado = json_decode($item->getJSON(), true)['data'];
        $this->assertEquals(2.0, $guardado['tarifa']);
        $this->assertEquals(11.0, $guardado['peso_volumetrico']);

        $this->api('GET', 'api/v1/ordenes/99999', null, $token)->assertStatus(404);

        $completa = $this->api('POST', 'api/v1/ordenes/' . $ordenId . '/completar', [], $token);
        $completa->assertOK();
        $this->assertSame(1, json_decode($completa->getJSON(), true)['data']['estado']);
        $this->api('PUT', 'api/v1/ordenes/' . $ordenId, $this->encabezado($geo), $token)->assertStatus(422);

        $pdf = $this->api('GET', 'api/v1/ordenes/' . $ordenId . '/pdf', null, $token);
        $pdf->assertOK();
        $pdf->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->response()->getBody());

        $cancelada = $this->api('POST', 'api/v1/ordenes/' . $ordenId . '/cancelar', [], $token);
        $cancelada->assertOK();
        $cuerpo = json_decode($cancelada->getJSON(), true)['data'];
        $this->assertSame(3, $cuerpo['estado']);
        $this->assertNull($cuerpo['tracking']);
        $this->assertSame(3, (int) model(OrdenModel::class)->find($ordenId)->estado);
    }

    public function testFiltrosDeEstadoTrackingYConsolidado(): void
    {
        $token = $this->token();
        $this->db->table('neg_orden')->insertBatch([
            ['anio' => 2026, 'origen' => 'GT', 'estado' => 1, 'tracking' => null, 'consolidado' => null, 'user' => 1],
            ['anio' => 2026, 'origen' => 'GT', 'estado' => 1, 'tracking' => 1, 'consolidado' => 8, 'user' => 1],
            ['anio' => 2026, 'origen' => 'GT', 'estado' => 3, 'tracking' => null, 'consolidado' => null, 'user' => 1],
        ]);
        $ids = array_column($this->db->table('neg_orden')->select('orden')->orderBy('orden', 'ASC')->get()->getResult(), 'orden');
        $this->assertCount(3, $ids);

        $sinEnviar = $this->api('GET', 'api/v1/ordenes?estado=1&tracking=0', null, $token);
        $sinEnviar->assertOK();
        $this->assertSame([(int) $ids[0]], array_column(json_decode($sinEnviar->getJSON(), true)['data'], 'orden'));

        $enviada = $this->api('GET', 'api/v1/ordenes?tracking=1&consolidado=si', null, $token);
        $enviada->assertOK();
        $fila = json_decode($enviada->getJSON(), true)['data'][0];
        $this->assertSame((int) $ids[1], $fila['orden']);
        $this->assertSame(1, $fila['tracking']);
        $this->assertSame(8, $fila['consolidado']);

        $alias = $this->api('GET', 'api/v1/ordenes?estado=9', null, $token);
        $alias->assertOK();
        $canceladas = json_decode($alias->getJSON(), true)['data'];
        $this->assertSame([(int) $ids[2]], array_column($canceladas, 'orden'));
        $this->assertSame(3, $canceladas[0]['estado']);

        $this->api('GET', 'api/v1/ordenes?estado=2', null, $token)->assertStatus(400);
        $this->api('GET', 'api/v1/ordenes?tracking=4', null, $token)->assertStatus(400);
        $this->api('GET', 'api/v1/ordenes?consolidado=talvez', null, $token)->assertStatus(400);
    }

    public function testEmbarqueCerradoNoSeAsignaALaOrden(): void
    {
        $geo   = $this->geografia();
        $token = $this->token();

        $creado = $this->api('POST', 'api/v1/embarques', ['descripcion' => 'Cerrar'], $token);
        $creado->assertStatus(201);
        $id = json_decode($creado->getJSON(), true)['data']['embarque'];
        $this->assertSame(0, (int) model(EmbarqueModel::class)->find($id)->estado);

        $this->api('POST', 'api/v1/embarques/' . $id . '/cerrar', [], $token)->assertOK();
        $this->assertSame(1, (int) model(EmbarqueModel::class)->find($id)->estado);
        $this->api('POST', 'api/v1/embarques/' . $id . '/cerrar', [], $token)->assertStatus(422);

        $cuerpo             = $this->encabezado($geo);
        $cuerpo['embarque'] = $id;
        $this->api('POST', 'api/v1/ordenes', $cuerpo, $token)->assertStatus(422);
    }

    public function testLoginSeLimita(): void
    {
        cache()->clean();
        $api  = config(Api::class);
        $prev = $api->loginCapacity;
        $api->loginCapacity = 1;

        try {
            $this->api('POST', 'api/v1/auth/login', [
                'username' => 'ana',
                'password' => 'nope',
            ])->assertStatus(401);
            $this->api('POST', 'api/v1/auth/login', [
                'username' => 'ana',
                'password' => 'secret',
            ])->assertStatus(429);
        } finally {
            $api->loginCapacity = $prev;
            cache()->clean();
        }
    }

    public function testDashboardReducidoSegunRol(): void
    {
        $this->db->table('neg_orden')->insert(['anio' => 2026, 'origen' => 'GT', 'estado' => OrdenModel::INICIADA, 'user' => 1]);
        $this->db->table('neg_orden')->insert(['anio' => 2026, 'origen' => 'GT', 'estado' => OrdenModel::COMPLETADA, 'tracking' => OrdenModel::TRACKING_ENVIADA, 'user' => 1]);

        $this->usuario('repartidor', 4);
        // El throttler compartido conserva la caché de tests anteriores.
        Services::resetSingle('throttler');
        cache()->clean();
        $tokenEnvios = $this->token('repartidor');
        $tokenAdmin  = $this->token();

        $admin = json_decode($this->api('GET', 'api/v1/dashboard', null, $tokenAdmin)->getJSON(), true)['data'];
        $flujo = array_column($admin['flujo'], 'total', 'clave');
        $this->assertSame(1, $flujo['iniciadas']);
        $this->assertSame(1, $flujo['en_ruta']);
        $this->assertCount(3, $admin['consolidados']);
        $this->assertArrayHasKey('ingresos_usd', $admin['mes']);
        $this->assertArrayNotHasKey('tendencia', $admin);

        $envios = json_decode($this->api('GET', 'api/v1/dashboard', null, $tokenEnvios)->getJSON(), true)['data'];
        $this->assertNull($envios['mes']);
        $this->assertSame(['en_ruta', 'recibidas'], array_column($envios['flujo'], 'clave'));
        $this->assertCount(2, $envios['consolidados']);
    }

    private function token(string $username = 'ana', string $password = 'secret'): string
    {
        $result = $this->api('POST', 'api/v1/auth/login', [
            'username'    => $username,
            'password'    => $password,
            'dispositivo' => 'phpunit',
        ]);
        $result->assertOK();

        return json_decode($result->getJSON(), true)['data']['token'];
    }

    /**
     * @param array<string, mixed>|null $body
     */
    private function api(string $method, string $path, ?array $body = null, ?string $token = null): \CodeIgniter\Test\TestResponse
    {
        $this->withHeaders($token === null ? [] : ['Authorization' => 'Bearer ' . $token]);
        $this->withBodyFormat('json');

        return match (strtoupper($method)) {
            'POST'   => $this->post($path, $body ?? []),
            'PUT'    => $this->put($path, $body ?? []),
            'DELETE' => $this->delete($path),
            default  => $this->get($path),
        };
    }

    private function usuario(string $name, int $rol): void
    {
        $this->db->table('seg_personas')->insert([
            'nombres'   => $name,
            'apellidos' => 'Api',
            'email'     => $name . '@example.com',
        ]);
        $this->db->table('seg_usuarios')->insert([
            'persona'  => (int) $this->db->insertID(),
            'name'     => $name,
            'pass'     => sha1('secret'),
            'inactivo' => 0,
            'rol'      => $rol,
        ]);
    }

    /**
     * @return array{gt: int, us: int, tipo: int, producto: int, embarque: int}
     */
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
            'ciudad'        => $us,
            'monto'         => 15,
            'user_add'      => 1,
        ]);
        $this->db->table('neg_embarque')->insert([
            'descripcion' => 'Embarque API',
            'estado'      => 0,
            'user_add'    => 1,
        ]);

        return [
            'gt'       => $gt,
            'us'       => $us,
            'tipo'     => $tipo,
            'producto' => $producto,
            'embarque' => (int) $this->db->insertID(),
        ];
    }

    /**
     * @param array{gt: int, us: int, embarque: int} $geo
     *
     * @return array<string, mixed>
     */
    private function encabezado(array $geo): array
    {
        return [
            'origen' => [
                'nombres'   => 'Ana',
                'apellidos' => 'Origen',
                'ciudad'    => $geo['gt'],
                'direccion' => 'Calle 1',
                'telefono'  => '111',
                'correo'    => 'ana@example.invalid',
            ],
            'destino' => [
                'nombres'   => 'Luis',
                'apellidos' => 'Destino',
                'ciudad'    => $geo['us'],
                'direccion' => 'Main 2',
                'telefono'  => '222',
            ],
            'embarque'      => $geo['embarque'],
            'cobro_destino' => true,
        ];
    }
}
