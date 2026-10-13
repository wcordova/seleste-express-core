<?php

declare(strict_types=1);

use App\Models\EmbarqueModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class EmbarqueFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    public function testSinSesionRedirigeAlLogin(): void
    {
        $this->get('neg/embarque')->assertRedirectTo(site_url('login'));
    }

    public function testRolNoAdminRecibe403(): void
    {
        $result = $this->withSession([
            'session' => true,
            'rol'     => 4,
            'usuario' => 2,
            'nombre'  => 'Envios',
        ])->get('neg/embarque');
        $result->assertStatus(403);
        $result->assertSee('No tiene permiso');
    }

    public function testMenuEmbarqueApuntaACi4(): void
    {
        $body = html_entity_decode(
            $this->withSession($this->admin())->get('dashboard')->response()->getBody(),
            ENT_QUOTES | ENT_HTML5
        );
        $this->assertStringContainsString('/neg/embarque', $body);
        $this->assertStringNotContainsString('index.php/neg/embarque', $body);
        $this->assertStringContainsString('/neg/seguimiento/consolidadoInicializado', $body);
        $this->assertStringNotContainsString('index.php/neg/seguimiento/consolidadoInicializado', $body);
    }

    public function testCrearYEditarEmbarque(): void
    {
        $token = $this->tokenFrom('neg/embarque/form');
        $alta  = $this->withSession($this->admin())->post('neg/embarque', [
            'csrf_test_name' => $token,
            'descripcion'    => '',
        ]);
        $alta->assertRedirect();
        $this->assertNotSame('', (string) session()->getFlashdata('eerror'));

        $token = $this->tokenFrom('neg/embarque/form');
        $creado = $this->withSession($this->admin())->post('neg/embarque', [
            'csrf_test_name' => $token,
            'descripcion'    => 'E6 Pantalla',
        ]);
        $row = model(EmbarqueModel::class)->where('descripcion', 'E6 Pantalla')->first();
        $this->assertNotNull($row);
        $this->assertSame(0, (int) $row->estado);
        $creado->assertRedirectTo(site_url('neg/embarque/form/' . $row->embarque));
        $this->assertSame('Registro creado satisfactoriamente', session()->getFlashdata('eok'));

        $page = $this->withSession($this->admin())->get('neg/embarque/form/' . $row->embarque);
        $page->assertOK();
        $page->assertSee('E-' . $row->embarque);
        $page->assertSee('E6 Pantalla');

        $lista = $this->withSession($this->admin())->get('neg/embarque');
        $lista->assertSee('E' . $row->embarque);
        $lista->assertSee('E6 Pantalla');

        $token = $this->tokenFrom('neg/embarque/form/' . $row->embarque);
        $this->withSession($this->admin())->post('neg/embarque/' . $row->embarque, [
            'csrf_test_name' => $token,
            'descripcion'    => 'E6 Editado',
        ])->assertRedirectTo(site_url('neg/embarque/form/' . $row->embarque));
        $this->assertSame('E6 Editado', model(EmbarqueModel::class)->find($row->embarque)->descripcion);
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
