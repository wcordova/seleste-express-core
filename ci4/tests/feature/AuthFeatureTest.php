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
        $this->assertStringContainsString('Volver al sistema actual', $body);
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

        $dash = $this->withSession()->get('dashboard');
        $dash->assertOK();
        $body = $dash->response()->getBody();
        $this->assertStringContainsString('be-wrapper', $body);
        $this->assertStringContainsString('be-left-sidebar', $body);
        $this->assertStringContainsString('Guías', $body);
        $this->assertStringContainsString('index.php/neg/orden', html_entity_decode($body, ENT_QUOTES | ENT_HTML5));
        $this->assertStringContainsString('Ana Prueba', $body);

        $out = $this->withSession()->get('logout');
        $out->assertRedirectTo(site_url('login'));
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
