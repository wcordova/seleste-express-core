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
        $guia = model(OrdenModel::class)->find($a);
        $this->assertSame(OrdenModel::COMPLETADA, (int) $guia->estado);
        $this->assertSame((int) $row->consolidado, OrdenModel::consolidadoDe($guia));
        $this->assertSame(1, $this->db->table('neg_orden_estados')->where('orden', $a)->where('estado', 'CONSOLIDADO')->countAllResults());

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
        foreach ([$a, $b] as $orden) {
            $this->assertSame(OrdenModel::TRACKING_ENVIADA, OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));
            $this->assertSame(1, $this->db->table('neg_orden_estados')->where('orden', $orden)->where('estado', 'ENVIADO')->countAllResults());
        }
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

        $validar = $this->withSession($this->admin())->get('neg/seguimiento/consolidado/' . $row->consolidado . '/validar');
        $validar->assertDontSee('placeholder="Desconsolidar"', null);
        $validar->assertSee('Todas las guías ya fueron desconsolidadas y recibidas.');

        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado . '/validar');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/cerrar', [
            'csrf_test_name' => $token,
        ]);
        $this->assertSame(9, (int) model(ConsolidadoModel::class)->find($row->consolidado)->estado);
        $this->assertSame('El consolidado ha sido cerrado.', session()->getFlashdata('eok'));
        $this->assertSame((int) $row->consolidado, OrdenModel::consolidadoDe(model(OrdenModel::class)->find($a)));
        $this->assertSame((int) $row->consolidado, OrdenModel::consolidadoDe(model(OrdenModel::class)->find($b)));
        $this->assertSame(1, $this->db->table('neg_orden_estados')->where('orden', $a)->where('estado', 'DESCONSOLIDADO')->countAllResults());
        foreach ([$a, $b] as $orden) {
            $this->assertSame(OrdenModel::TRACKING_RECIBIDA, OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));
            $this->assertSame(1, $this->db->table('neg_orden_estados')->where('orden', $orden)->where('estado', 'RECIBIDO')->countAllResults());
        }

        $recibidas = $this->withSession($this->admin())->get('neg/seguimiento/recibidas');
        $recibidas->assertSee('Finalizar');
        $recibidas->assertDontSee('Regresar');
        $token = $this->tokenFrom('neg/seguimiento/recibidas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/recibidas',
            'orden'          => $a,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
            'regresa'        => '1',
        ]);
        $this->assertSame(OrdenModel::TRACKING_RECIBIDA, OrdenModel::trackingDe(model(OrdenModel::class)->find($a)));
    }

    public function testGuiaConsolidadaSeRecibeAlDesconsolidar(): void
    {
        $orden = $this->orden(OrdenModel::COMPLETADA);
        $id = $this->consolidadoCon($orden);
        $this->estadoConsolidado($id, 'neg/seguimiento/consolidadoInicializado', 1);

        $enviadas = $this->withSession($this->admin())->get('neg/seguimiento/enviadas');
        $enviadas->assertSee('Se recibe al desconsolidar');

        $token = $this->tokenFrom('neg/seguimiento/enviadas');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/enviadas',
            'orden'          => $orden,
            'tracking'       => OrdenModel::TRACKING_RECIBIDA,
        ]);
        $this->assertSame('La guía #' . $orden . ' se recibe al desconsolidar el consolidado #' . $id . '.', session()->getFlashdata('eerror'));
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));

        $token = $this->tokenFrom('neg/seguimiento/consolidadoEnviado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $id . '/desconsolidar', [
            'csrf_test_name' => $token,
            'orden'          => (string) $orden,
        ]);
        $this->assertSame('El consolidado debe estar recibido para desconsolidar sus guías.', session()->getFlashdata('eerror'));
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));
    }

    public function testQuitarDevuelveConsolidadoANull(): void
    {
        $orden = $this->orden(OrdenModel::COMPLETADA);
        $token = $this->tokenFrom('neg/seguimiento/consolidadoInicializado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado', [
            'csrf_test_name' => $token,
        ]);
        $row = model(ConsolidadoModel::class)->orderBy('consolidado', 'DESC')->first();
        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/asignar', [
            'csrf_test_name' => $token,
            'orden'          => $orden,
        ]);
        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $row->consolidado);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $row->consolidado . '/quitar', [
            'csrf_test_name' => $token,
            'orden'          => $orden,
        ]);
        $this->assertNull(OrdenModel::consolidadoDe(model(OrdenModel::class)->find($orden)));
        $this->assertSame(0, $this->db->table('neg_consolidado_orden')->where('orden', $orden)->countAllResults());
        $this->assertSame(1, $this->db->table('neg_orden_estados')->where('orden', $orden)->where('estado', 'DESCONSOLIDADO')->countAllResults());
    }

    public function testGuiaConsolidadaSoloViajaConSuConsolidado(): void
    {
        $orden = $this->orden(OrdenModel::COMPLETADA);
        $suelta = $this->orden(OrdenModel::COMPLETADA);
        $id = $this->consolidadoCon($orden);

        $lista = $this->withSession($this->admin())->get('neg/orden');
        $this->assertSame(1, preg_match('/#' . $orden . '<\/td>.*?<\/tr>/s', $lista->getBody(), $fila));
        $this->assertStringContainsString('Consolidado #' . $id, $fila[0]);
        $this->assertStringNotContainsString('Editar', $fila[0]);
        $this->assertStringNotContainsString('/cancelar', $fila[0]);
        $this->assertSame(1, preg_match('/#' . $suelta . '<\/td>.*?<\/tr>/s', $lista->getBody(), $fila));
        $this->assertStringContainsString('/cancelar', $fila[0]);

        $pendientes = $this->withSession($this->admin())->get('neg/seguimiento/pendientes');
        $pendientes->assertSee('Se envía con el consolidado');

        $token = $this->tokenFrom('neg/seguimiento/pendientes');
        $this->withSession($this->admin())->post('neg/seguimiento/estado', [
            'csrf_test_name' => $token,
            'lista'          => 'neg/seguimiento/pendientes',
            'orden'          => $orden,
            'tracking'       => OrdenModel::TRACKING_ENVIADA,
        ]);
        $this->assertSame('La guía #' . $orden . ' se envía con el consolidado #' . $id . '.', session()->getFlashdata('eerror'));
        $this->assertNull(OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));

        $token = $this->tokenFrom('neg/orden');
        $this->withSession($this->admin())->post('neg/orden/' . $orden . '/cancelar', ['csrf_test_name' => $token]);
        $this->assertSame(OrdenModel::COMPLETADA, (int) model(OrdenModel::class)->find($orden)->estado);

        $this->estadoConsolidado($id, 'neg/seguimiento/consolidadoInicializado', 1);
        $this->assertSame(OrdenModel::TRACKING_ENVIADA, OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));
        $this->assertNull(OrdenModel::trackingDe(model(OrdenModel::class)->find($suelta)));

        $this->estadoConsolidado($id, 'neg/seguimiento/consolidadoEnviado', 0, true);
        $this->assertSame(0, (int) model(ConsolidadoModel::class)->find($id)->estado);
        $this->assertNull(OrdenModel::trackingDe(model(OrdenModel::class)->find($orden)));
    }

    public function testListadosDeIniciadasYCompletadas(): void
    {
        $iniciada   = $this->orden(OrdenModel::INICIADA);
        $sinEnviar  = $this->orden(OrdenModel::COMPLETADA);
        $finalizada = $this->orden(OrdenModel::COMPLETADA);
        $this->db->table('neg_orden')->where('orden', $finalizada)->update(['tracking' => OrdenModel::TRACKING_FINALIZADA]);
        $consolidada = $this->orden(OrdenModel::COMPLETADA);
        $this->consolidadoCon($consolidada);

        $ids = fn (string $url): array => array_map('intval', preg_match_all('/<td class="fw-bold">#(\d+)<\/td>/', $this->withSession($this->admin())->get($url)->getBody(), $m) ? $m[1] : []);

        $this->assertEqualsCanonicalizing([$iniciada, $sinEnviar, $consolidada], $ids('neg/orden'));
        $this->assertEqualsCanonicalizing([$sinEnviar, $finalizada, $consolidada], $ids('neg/orden/completadas'));
        $this->assertSame([$consolidada], $ids('neg/orden/completadas?tipo=consolidadas'));
        $this->assertEqualsCanonicalizing([$sinEnviar, $finalizada], $ids('neg/orden/completadas?tipo=solas'));
        $this->assertSame([$finalizada], $ids('neg/orden/completadas?tipo=solas&envio=finalizada'));
        $this->assertSame([], $ids('neg/orden/completadas?tipo=consolidadas&envio=finalizada'));
    }

    public function testGuiaEnviadaNoSePuedeConsolidar(): void
    {
        $libre   = $this->orden(OrdenModel::COMPLETADA);
        $enviada = $this->orden(OrdenModel::COMPLETADA);
        $this->db->table('neg_orden')->where('orden', $enviada)->update(['tracking' => OrdenModel::TRACKING_ENVIADA]);
        $id = $this->consolidadoCon($libre);

        $form = $this->withSession($this->admin())->get('neg/seguimiento/consolidado/' . $id);
        $form->assertDontSee('value="' . $enviada . '"', null);

        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $id);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $id . '/asignar', [
            'csrf_test_name' => $token,
            'orden'          => $enviada,
        ]);
        $this->assertSame('Error en asignación de guia', session()->getFlashdata('eerror'));
        $this->assertNull(OrdenModel::consolidadoDe(model(OrdenModel::class)->find($enviada)));
    }

    public function testConsolidadoVacioNoSeEnvia(): void
    {
        $token = $this->tokenFrom('neg/seguimiento/consolidadoInicializado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado', ['csrf_test_name' => $token]);
        $id = (int) model(ConsolidadoModel::class)->orderBy('consolidado', 'DESC')->first()->consolidado;

        $this->estadoConsolidado($id, 'neg/seguimiento/consolidadoInicializado', 1);
        $this->assertSame('El consolidado no tiene guías para enviar.', session()->getFlashdata('eerror'));
        $this->assertSame(0, (int) model(ConsolidadoModel::class)->find($id)->estado);
    }

    private function consolidadoCon(int $orden): int
    {
        $token = $this->tokenFrom('neg/seguimiento/consolidadoInicializado');
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado', ['csrf_test_name' => $token]);
        $id = (int) model(ConsolidadoModel::class)->orderBy('consolidado', 'DESC')->first()->consolidado;
        $token = $this->tokenFrom('neg/seguimiento/consolidado/' . $id);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/' . $id . '/asignar', [
            'csrf_test_name' => $token,
            'orden'          => $orden,
        ]);

        return $id;
    }

    private function estadoConsolidado(int $id, string $lista, int $estado, bool $regresa = false): void
    {
        $token = $this->tokenFrom($lista);
        $this->withSession($this->admin())->post('neg/seguimiento/consolidado/estado', [
            'csrf_test_name' => $token,
            'lista'          => $lista,
            'consolidado'    => $id,
            'estado'         => $estado,
            'regresa'        => $regresa ? '1' : '0',
        ]);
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
