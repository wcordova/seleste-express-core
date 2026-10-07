<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Caracterización del CI3 actual: si alguien cambia login, estados o menú, estos tests fallan
 * antes de portar a CI4. No arrancan el framework.
 */
final class Ci3CharacterizationTest extends TestCase
{
	private function src(string $relative): string
	{
		$path = SELESTE_CI3_ROOT . '/' . $relative;
		$this->assertFileExists($path, 'Falta archivo CI3: ' . $relative);
		$contents = file_get_contents($path);
		$this->assertNotFalse($contents);
		return $contents;
	}

	public function testLoginUsaBase64YSha1YRechazaCredencialesInvalidas(): void
	{
		$init = $this->src('application/controllers/home/Init.php');

		$this->assertStringContainsString("base64_decode(\$this->input->post('password')", $init);
		$this->assertStringContainsString("sha1(\$pass)", $init);
		$this->assertStringContainsString("'usu.inactivo' => 0", $init);
		$this->assertStringContainsString("redirect(site_url('login'))", $init);
		$this->assertStringContainsString("flashdata('ilogin'", $init);
	}

	public function testHayUsuarioSoloMiraSesionSinRol(): void
	{
		$helper = $this->src('application/helpers/validacion_usuario_helper.php');
		$this->assertStringContainsString("\$_SESSION['session']", $helper);
		$this->assertStringNotContainsString("userdata('rol')", $helper);
		$this->assertStringContainsString('Login/sesionInvalida', $helper);
	}

	public function testProductosTieneCrudSobreClaProductos(): void
	{
		$controller = $this->src('application/controllers/cla/Productos.php');
		$model = $this->src('application/models/cla/Model_productos.php');

		foreach (array('function index', 'function form', 'function create', 'function edit') as $fn) {
			$this->assertStringContainsString($fn, $controller);
		}
		$this->assertStringContainsString("->insert('cla_productos'", $model);
		$this->assertStringContainsString("->update('cla_productos'", $model);
		$this->assertStringContainsString("->get('cla_productos')", $model);
	}

	public function testAltaGuiaCreaClientesYOrdenSinTransaccion(): void
	{
		$orden = $this->src('application/controllers/neg/Orden.php');

		$this->assertStringContainsString('function encabezado()', $orden);
		$this->assertStringContainsString('$this->Model_cliente->create($clienteOrigen)', $orden);
		$this->assertStringContainsString('$this->Model_cliente->create($clienteDestino)', $orden);
		$this->assertStringContainsString('$this->Model_orden->create($ordenEncabezado)', $orden);
		$this->assertStringContainsString("'anio' => date(\"Y\")", $orden);
		$this->assertStringNotContainsString('trans_start', $orden);
		$this->assertStringContainsString("getOrdenesList(array(0, 1))", $orden);
	}

	public function testCompletarOrdenEsEstado1YCancelarEs9(): void
	{
		$orden = $this->src('application/controllers/neg/Orden.php');

		$this->assertMatchesRegularExpression("/function completarOrden\\(\\)[\\s\\S]*?'estado'\\s*=>\\s*1/", $orden);
		$this->assertMatchesRegularExpression("/function cancelarOrden\\(\\)[\\s\\S]*?'estado'\\s*=>\\s*9/", $orden);
	}

	public function testSeguimientoCambiaEstado1a2a3a4YParseaCodigoDeBarra(): void
	{
		$seg = $this->src('application/controllers/neg/Seguimiento.php');
		$pend = $this->src('application/views/neg/seguimiento/index/pendientes.php');
		$env = $this->src('application/views/neg/seguimiento/index/enviados.php');
		$rec = $this->src('application/views/neg/seguimiento/index/recibidos.php');
		$menu = $this->src('application/views/layout/menu.php');

		$this->assertStringContainsString("getOrdenesList(array(1))", $seg);
		$this->assertStringContainsString("getOrdenesList(array(2))", $seg);
		$this->assertStringContainsString("getOrdenesList(array(3))", $seg);
		$this->assertStringContainsString("explode(\"-\", \$orden)[2]", $seg);

		$this->assertStringContainsString('cambiarEstadoOrden(this.value, 2)', $pend);
		$this->assertStringContainsString("cambiarEstadoOrden('<?= \$row->orden; ?>', 2)", $pend);
		$this->assertStringContainsString('cambiarEstadoOrden(this.value, 3)', $env);
		$this->assertStringContainsString("cambiarEstadoOrden('<?= \$row->orden; ?>', 1, 1)", $env);
		$this->assertStringContainsString('cambiarEstadoOrden(this.value, 4)', $rec);
		$this->assertStringContainsString("cambiarEstadoOrden('<?= \$row->orden; ?>', 2, 1)", $rec);

		$this->assertStringContainsString("getOrdenesList(array(1))", $menu);
		$this->assertStringContainsString("getOrdenesList(array(2))", $menu);
		$this->assertStringContainsString("getOrdenesList(array(3))", $menu);
	}

	public function testConsolidadosYTriggersPonenOrdenEn11YVuelvenA1(): void
	{
		$seg = $this->src('application/controllers/neg/Seguimiento.php');
		$sql = $this->src('public/docs/script.sql');

		$this->assertStringContainsString("getOrdenesList(array(0))", $seg);
		$this->assertStringContainsString("getOrdenesList(array(1))", $seg);
		$this->assertStringContainsString("getOrdenesList(array(2))", $seg);
		$this->assertMatchesRegularExpression("/function cerrarConsolidado[\\s\\S]*?'estado'\\s*=>\\s*9/", $seg);

		$this->assertStringContainsString('neg_consolidado_orden_AFTER_INSERT', $sql);
		$this->assertStringContainsString('SET estado = 11', $sql);
		$this->assertStringContainsString('neg_consolidado_orden_AFTER_DELETE', $sql);
		$this->assertStringContainsString("estado = \"CONSOLIDADO\"", $sql);
		$this->assertStringContainsString("estado = \"CANCELADO\"", $sql);
	}

	public function testRolesMenuSoloUnoYCuatroAunqueDumpTieneCinco(): void
	{
		$menu = $this->src('application/views/layout/menu.php');
		$sql = $this->src('public/docs/script.sql');

		$this->assertStringContainsString("userdata('rol') == 1", $menu);
		$this->assertStringContainsString("userdata('rol') == 4", $menu);
		$this->assertStringNotContainsString("userdata('rol') == 5", $menu);
		$this->assertStringNotContainsString("userdata('rol') == 2", $menu);

		$this->assertStringContainsString("(1,'Administrador'", $sql);
		$this->assertStringContainsString("(4,'Envíos'", $sql);
		$this->assertStringContainsString("(5,'Receptor US'", $sql);
	}

	public function testPdfPrintOrdenUsaDompdfYCode128ConOrigenAnioOrden(): void
	{
		$reportes = $this->src('application/controllers/neg/Reportes.php');

		$this->assertStringContainsString('function printOrden', $reportes);
		$this->assertStringContainsString("new DOMPDF()", $reportes);
		$this->assertStringContainsString('TYPE_CODE_128', $reportes);
		$this->assertStringContainsString("\$datosOrden->origen . '-' . \$datosOrden->anio . '-' . \$orden", $reportes);
		$this->assertStringContainsString("neg/orden/print/orden2", $reportes);
		$this->assertFileExists(SELESTE_CI3_ROOT . '/application/views/neg/orden/print/orden2.php');
	}

	public function testTablasGastoNoEstanEnDumpYModeloLasUsa(): void
	{
		$sql = $this->src('public/docs/script.sql');
		$gasto = $this->src('application/models/cla/Model_gasto.php');

		$this->assertStringNotContainsString('CREATE TABLE `gasto`', $sql);
		$this->assertStringNotContainsString('CREATE TABLE `tipo_gasto`', $sql);
		$this->assertStringContainsString("->get('tipo_gasto')", $gasto);
		$this->assertStringContainsString("->insert('gasto'", $gasto);
		$this->assertStringContainsString("->delete('neg_detalle_orden')", $gasto);
	}
}
