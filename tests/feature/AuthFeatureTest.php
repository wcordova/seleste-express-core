<?php

declare(strict_types=1);

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class AuthFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testLoginMuestraSplashBeagleSinMaterial(): void
    {
        $result = $this->get('login');
        $result->assertOK();
        $body = $result->response()->getBody();
        $this->assertStringContainsString('be-splash-screen', $body);
        $this->assertStringContainsString('csrf_test_name', $body);
        $this->assertStringNotContainsString('Volver al sistema actual', $body);
        $this->assertStringNotContainsString('mdc-', $body);
        $this->assertStringNotContainsString('Material Design', $body);
    }

    public function testDashboardSinSesionRedirigeALogin(): void
    {
        $result = $this->get('dashboard');
        $result->assertRedirectTo(site_url('login'));
    }

    public function testLoginCredencialesInvalidas(): void
    {
        $token = $this->csrfFromLogin();
        $result = $this->post('login', [
            'username'      => 'ana',
            'password'      => 'nope',
            'csrf_test_name' => $token,
        ]);
        $result->assertRedirectTo(site_url('login'));
        $this->assertSame('Credenciales Invalidas', session()->getFlashdata('ilogin'));
    }

    public function testLoginSha1YLogout(): void
    {
        $token  = $this->csrfFromLogin();
        $result = $this->post('login', [
            'username'       => 'ana',
            'password'       => 'secret',
            'csrf_test_name' => $token,
        ]);
        $result->assertRedirectTo(site_url('dashboard'));
        $this->assertTrue(session()->get('session'));
        $this->assertSame(1, (int) session('rol'));
        $this->assertSame('7.80', (string) session('cambio'));

        $dash = $this->withSession()->get('dashboard');
        $dash->assertOK();
        $body = $dash->response()->getBody();
        $this->assertStringContainsString('be-wrapper', $body);
        $this->assertStringContainsString('be-left-sidebar', $body);
        $this->assertStringContainsString('Guías', $body);
        $decoded = html_entity_decode($body, ENT_QUOTES | ENT_HTML5);
        $this->assertStringContainsString('/neg/orden', $decoded);
        $this->assertStringContainsString('/neg/seguimiento/pendientes', $decoded);
        $this->assertStringContainsString('/neg/seguimiento/consolidadoInicializado', $decoded);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/consolidadoInicializado', $decoded);
        $this->assertStringContainsString('Ana Prueba', $body);

        $out = $this->withSession()->get('logout');
        $out->assertRedirectTo(site_url('login'));
        $out->assertSessionMissing('session');
        $out->assertSessionMissing('usuario');
    }

    public function testLoginAceptaPasswordEnBase64ComoElFormulario(): void
    {
        $token  = $this->csrfFromLogin();
        $result = $this->post('login', [
            'username'       => 'ana',
            'password'       => base64_encode('secret'),
            'csrf_test_name' => $token,
        ]);
        $result->assertRedirectTo(site_url('dashboard'));
        $this->assertTrue(session()->get('session'));
    }

    public function testUsuarioInactivoNoEntra(): void
    {
        $token  = $this->csrfFromLogin();
        $result = $this->post('login', [
            'username'       => 'ina',
            'password'       => 'secret',
            'csrf_test_name' => $token,
        ]);
        $result->assertRedirectTo(site_url('login'));
        $this->assertNotTrue(session()->get('session'));
    }

    public function testMenuRolEnviosApuntaGuiasACi3(): void
    {
        $result = $this->withSession([
            'session' => true,
            'rol'     => 4,
            'nombre'  => 'Envios',
            'cambio'  => '7.80',
        ])->get('dashboard');
        $result->assertOK();
        $body = html_entity_decode($result->response()->getBody(), ENT_QUOTES | ENT_HTML5);
        $this->assertStringNotContainsString('core/personas', $body);
        $this->assertStringContainsString('/neg/seguimiento/enviadas', $body);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/enviadas', $body);
        $this->assertStringNotContainsString('mdc-', $body);
    }

    public function testLoginPasswordHashModerno(): void
    {
        $token  = $this->csrfFromLogin();
        $result = $this->post('login', [
            'username'       => 'beto',
            'password'       => 'modern',
            'csrf_test_name' => $token,
        ]);
        $result->assertRedirectTo(site_url('dashboard'));
        $this->assertTrue(session()->get('session'));
    }

    public function testPostLoginSinCsrfEsRechazado(): void
    {
        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
        $this->post('login', [
            'username' => 'ana',
            'password' => 'secret',
        ]);
    }

    private function csrfFromLogin(): string
    {
        $page = $this->get('login');
        $page->assertOK();
        $body = $page->response()->getBody();
        $this->assertMatchesRegularExpression('/name="csrf_test_name"[^>]*value="([^"]+)"|value="([^"]+)"[^>]*name="csrf_test_name"/', $body);
        if (preg_match('/name="csrf_test_name" value="([^"]+)"/', $body, $m) === 1) {
            return $m[1];
        }
        if (preg_match('/value="([^"]+)" name="csrf_test_name"/', $body, $m) === 1) {
            return $m[1];
        }

        return csrf_hash();
    }
}
