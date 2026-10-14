<?php

declare(strict_types=1);

use App\Models\RolModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class CoreFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        model(RolModel::class)->insert([
            'nombre'      => 'Administrador',
            'descripcion' => 'Todos los permisos',
            'inactivo'    => 0,
            'user_add'    => 1,
        ]);
    }

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('core/personas')->assertRedirectTo(site_url('login'));
        $this->get('core/roles')->assertRedirectTo(site_url('login'));
        $this->get('core/usuarios')->assertRedirectTo(site_url('login'));
    }

    public function testRolNoAdminRecibe403(): void
    {
        $session = [
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
        ];

        foreach (['core/personas', 'core/roles', 'core/usuarios'] as $path) {
            $result = $this->withSession($session)->get($path);
            $result->assertStatus(403);
            $result->assertSee('No tiene permiso');
        }
    }

    public function testAdminListaPersonasYMenuApuntaACi4(): void
    {
        $page = $this->withSession($this->admin())->get('core/personas');
        $page->assertOK();
        $page->assertSee('Ana');
        $page->assertSee('Listado de Personas');

        $dash = $this->withSession($this->admin())->get('dashboard');
        $body = html_entity_decode($dash->response()->getBody(), ENT_QUOTES | ENT_HTML5);
        $this->assertStringContainsString('/core/personas', $body);
        $this->assertStringNotContainsString('index.php/core/personas', $body);
        $this->assertStringContainsString('/core/cliente', $body);
        $this->assertStringNotContainsString('index.php/core/cliente', $body);
    }

    public function testCrearPersonaRechazaDatosVacios(): void
    {
        $token  = $this->tokenFrom('core/personas/form');
        $result = $this->withSession($this->admin())->post('core/personas', [
            'csrf_test_name' => $token,
            'nombres'        => '',
            'apellidos'      => '',
        ]);
        $result->assertRedirect();
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));
    }

    public function testCrearPersonaYRol(): void
    {
        $token = $this->tokenFrom('core/personas/form');
        $result = $this->withSession($this->admin())->post('core/personas', [
            'csrf_test_name' => $token,
            'nombres'        => 'Elena',
            'apellidos'      => 'Core',
            'email'          => 'elena-e3@example.com',
            'telefono'       => '5551234',
            'sexo'           => 'F',
            'cui'            => '',
        ]);
        $result->assertRedirectTo(site_url('core/personas/form'));
        $this->assertSame('Registro creado satisfactoriamente', session()->getFlashdata('eok'));

        $list = $this->withSession($this->admin())->get('core/personas');
        $list->assertSee('Elena');

        $token = $this->tokenFrom('core/roles/form');
        $role  = $this->withSession($this->admin())->post('core/roles', [
            'csrf_test_name' => $token,
            'nombre'         => 'E3 Temporal',
            'descripcion'    => 'Solo prueba',
        ]);
        $role->assertRedirectTo(site_url('core/roles/form'));
        $this->withSession($this->admin())->get('core/roles')->assertSee('E3 Temporal');
    }

    public function testAltaUsuarioGuardaHashModernoYEditarNoPisaLaClave(): void
    {
        $token = $this->tokenFrom('core/usuarios/form');
        $alta  = $this->withSession($this->admin())->post('core/usuarios', [
            'csrf_test_name' => $token,
            'persona'        => 1,
            'rol'            => 1,
            'name'           => 'e3nueva',
            'pass'           => 'clave-e3',
            'fecha_expira'   => '31/12/2099',
        ]);
        $alta->assertRedirectTo(site_url('core/usuarios/form'));

        $row = model(UserModel::class)->where('name', 'e3nueva')->first();
        $this->assertNotNull($row);
        $this->assertStringStartsWith('$2y$', (string) $row->pass);

        $login = $this->post('login', [
            'username'       => 'e3nueva',
            'password'       => 'clave-e3',
            'csrf_test_name' => $this->tokenFrom('login', []),
        ]);
        $login->assertRedirectTo(site_url('dashboard'));

        $antes = (string) model(UserModel::class)->find(1)->pass;
        $token = $this->tokenFrom('core/usuarios/form/1');
        $edit  = $this->withSession($this->admin())->post('core/usuarios/1', [
            'csrf_test_name' => $token,
            'persona'        => 2,
            'rol'            => 1,
            'name'           => 'ana',
            'pass'           => '',
            'fecha_expira'   => '31/12/2099',
            'inactivo'       => '0',
        ]);
        $edit->assertRedirectTo(site_url('core/usuarios/form/1'));
        $this->assertSame($antes, (string) model(UserModel::class)->find(1)->pass);

        $token = $this->tokenFrom('core/usuarios/form/1');
        $this->withSession($this->admin())->post('core/usuarios/1', [
            'csrf_test_name' => $token,
            'persona'        => 2,
            'rol'            => 1,
            'name'           => 'ana',
            'pass'           => 'nueva-clave-99',
            'fecha_expira'   => '31/12/2099',
            'inactivo'       => '0',
        ])->assertRedirectTo(site_url('core/usuarios/form/1'));

        $nuevo = (string) model(UserModel::class)->find(1)->pass;
        $this->assertStringStartsWith('$2y$', $nuevo);
        $this->assertNotSame($antes, $nuevo);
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

    /**
     * @param array<string, mixed> $session
     */
    private function tokenFrom(string $path, ?array $session = null): string
    {
        $request = $session === null ? $this->withSession($this->admin()) : $this->withSession($session);
        $page    = $request->get($path);
        $page->assertOK();
        $body = $page->response()->getBody();
        $this->assertSame(1, preg_match('/name="csrf_test_name" value="([^"]+)"/', $body, $m));

        return $m[1];
    }
}
