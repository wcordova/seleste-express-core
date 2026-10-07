<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Solo lectura contra selesteexdb. Si MySQL no corre en esta máquina, se omite (no es rojo).
 */
final class LiveDatabaseTest extends TestCase
{
	private ?mysqli $db = null;

	protected function setUp(): void
	{
		$this->db = $this->tryConnect();
		if ($this->db === null) {
			$this->markTestSkipped('MySQL no está disponible (E0 no exige levantar el servidor).');
		}
	}

	protected function tearDown(): void
	{
		if ($this->db instanceof mysqli) {
			$this->db->close();
		}
	}

	public function testSelectUnoYRolesYTriggersDelDump(): void
	{
		$one = $this->db->query('SELECT 1 AS ok');
		$this->assertNotFalse($one);
		$row = $one->fetch_assoc();
		$this->assertSame('1', (string) $row['ok']);

		$roles = $this->db->query('SELECT rol, nombre, inactivo FROM seg_roles ORDER BY rol');
		$this->assertNotFalse($roles);
		$byId = array();
		while ($r = $roles->fetch_assoc()) {
			$byId[(int) $r['rol']] = $r;
		}
		$this->assertArrayHasKey(1, $byId);
		$this->assertSame('Administrador', $byId[1]['nombre']);
		$this->assertArrayHasKey(4, $byId);
		$this->assertArrayHasKey(5, $byId);

		$tr = $this->db->query('SHOW TRIGGERS');
		$this->assertNotFalse($tr);
		$names = array();
		while ($t = $tr->fetch_assoc()) {
			$names[] = $t['Trigger'];
		}
		$this->assertContains('neg_consolidado_orden_AFTER_INSERT', $names);
		$this->assertContains('neg_orden_AFTER_UPDATE', $names);
	}

	private function tryConnect(): ?mysqli
	{
		$cfgPath = SELESTE_CI3_ROOT . '/application/config/database.php';
		if (!is_file($cfgPath)) {
			return null;
		}
		$cfg = file_get_contents($cfgPath);
		if ($cfg === false) {
			return null;
		}
		preg_match("/'hostname'\\s*=>\\s*'([^']*)'/", $cfg, $h);
		preg_match("/'username'\\s*=>\\s*'([^']*)'/", $cfg, $u);
		preg_match("/'password'\\s*=>\\s*'([^']*)'/", $cfg, $p);
		preg_match("/'database'\\s*=>\\s*'([^']*)'/", $cfg, $d);
		if (!isset($h[1], $u[1], $p[1], $d[1])) {
			return null;
		}

		mysqli_report(MYSQLI_REPORT_OFF);
		$hosts = array($h[1], '127.0.0.1');
		foreach ($hosts as $host) {
			$mysqli = @new mysqli($host, $u[1], $p[1], $d[1]);
			if ($mysqli instanceof mysqli && !$mysqli->connect_error) {
				return $mysqli;
			}
		}
		return null;
	}
}
