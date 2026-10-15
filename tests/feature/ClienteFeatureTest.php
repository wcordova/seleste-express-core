<?php

declare(strict_types=1);

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\PaisModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class ClienteFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    private int $ciudad = 0;

    protected function setUp(): void
    {
        parent::setUp();
        model(PaisModel::class)->insert([
            'pais'     => 'GT',
            'nombre'   => 'Guatemala',
            'inactivo' => 0,
            'user_add' => 1,
        ]);
        $this->ciudad = (int) model(CiudadModel::class)->insert([
            'pais'     => 'GT',
            'nombre'   => 'Mixco',
            'inactivo' => 0,
            'user_add' => 1,
        ]);
    }

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('core/cliente')->assertRedirectTo(site_url('login'));
    }

    public function testRolNoAdminRecibe403(): void
    {
        $result = $this->withSession([
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
        ])->get('core/cliente');
        $result->assertStatus(403);
        $result->assertSee('No tiene permiso');
    }

    public function testCrearRechazaDatosVacios(): void
    {
        $token  = $this->tokenFrom('core/cliente/form');
        $result = $this->withSession($this->admin())->post('core/cliente', [
            'csrf_test_name' => $token,
            'nombre'         => '',
        ]);
        $result->assertRedirect();
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));
    }

    public function testAltaEdicionYNitDuplicado(): void
    {
        $this->crear('Elena', 'Cliente', 'CF-E5');
        $this->assertSame('Registro creado satisfactoriamente', session()->getFlashdata('eok'));

        $lista = $this->withSession($this->admin())->get('core/cliente');
        $lista->assertOK();
        $lista->assertSee('Elena Cliente');
        $lista->assertSee('elena-e5@example.com');
        $lista->assertSee('<td>Guatemala</td>', null);
        $lista->assertSee('text-bg-success">Activo</span>', null);
        $lista->assertSee('id="filtro-texto"', null);
        $lista->assertSee('<option value="Guatemala">Guatemala</option>', null);

        $token = $this->tokenFrom('core/cliente/form');
        $dup   = $this->withSession($this->admin())->post('core/cliente', $this->datos($token, 'Otro', 'Nombre', 'CF-E5'));
        $dup->assertRedirect();
        $this->assertStringContainsString('mismo nit', (string) session()->getFlashdata('eerror'));

        $row = model(ClienteModel::class)->where('nit', 'CF-E5')->first();
        $this->assertNotNull($row);

        $token = $this->tokenFrom('core/cliente/form/' . $row->cliente);
        $this->withSession($this->admin())->post('core/cliente/' . $row->cliente, $this->datos($token, 'Elena', 'Editada', 'CF-E5'))
            ->assertRedirectTo(site_url('core/cliente/form/' . $row->cliente));
        $this->assertSame('Editada', model(ClienteModel::class)->find($row->cliente)->apellidos);

        $this->crear('Sin', 'Nit', '');
        $this->crear('Otro', 'SinNit', '');
        $this->assertSame(2, model(ClienteModel::class)->where('nit', null)->countAllResults());
    }

    private function crear(string $nombre, string $apellido, string $nit): void
    {
        $token = $this->tokenFrom('core/cliente/form');
        $this->withSession($this->admin())->post('core/cliente', $this->datos($token, $nombre, $apellido, $nit))
            ->assertRedirectTo(site_url('core/cliente/form'));
    }

    /**
     * @return array<string, string>
     */
    private function datos(string $token, string $nombre, string $apellido, string $nit): array
    {
        return [
            'csrf_test_name' => $token,
            'nombre'         => $nombre,
            'apellido'       => $apellido,
            'correo'         => 'elena-e5@example.com',
            'direccion'      => 'Zona 1',
            'cui'            => '1234567890101',
            'nit'            => $nit,
            'cpostal'        => '01001',
            'telefono'       => '5551111',
            'pais'           => 'GT',
            'ciudad'         => (string) $this->ciudad,
        ];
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
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $page->response()->getBody(), $m));

        return $m[1];
    }
}
