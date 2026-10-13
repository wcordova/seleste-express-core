<?php

declare(strict_types=1);

use App\Libraries\BanguatTipoCambio;
use App\Models\TipoCambioModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\E2AuthSeeder;

/**
 * @internal
 */
final class TipoCambioFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh   = true;
    protected $namespace = 'Tests\Support';
    protected $seed      = E2AuthSeeder::class;

    private const XML = <<<'XML'
<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <TipoCambioDiaResponse xmlns="http://www.banguat.gob.gt/variables/ws/">
      <TipoCambioDiaResult>
        <CambioDolar>
          <VarDolar>
            <fecha>14/10/2026</fecha>
            <referencia>7.63381</referencia>
          </VarDolar>
        </CambioDolar>
      </TipoCambioDiaResult>
    </TipoCambioDiaResponse>
  </soap:Body>
</soap:Envelope>
XML;

    public function testXmlInvalidoNoActualiza(): void
    {
        $antes = model(TipoCambioModel::class)->countAllResults();
        $dato  = (new BanguatTipoCambio(static fn () => '<no-es-cambio/>'))->consultar();
        $this->assertNull($dato);
        $this->assertSame($antes, model(TipoCambioModel::class)->countAllResults());
    }

    public function testRegistraElDiaYNoDuplicaLaMismaCifra(): void
    {
        $dato = (new BanguatTipoCambio(static fn () => self::XML))->consultar();
        $this->assertNotNull($dato);
        $this->assertSame('2026-10-14', $dato['fecha']);
        $this->assertSame('7.6338', $dato['cambio']);

        $modelo = model(TipoCambioModel::class);
        $this->assertTrue($modelo->registrar($dato, 1));
        $this->assertFalse($modelo->registrar($dato, 1));
        $this->assertSame(2, $modelo->countAllResults());
        $ultimo = $modelo->latest();
        $this->assertSame('7.6338', number_format((float) $ultimo->cambio, 4, '.', ''));
        $this->assertSame('2026-10-14', (string) $ultimo->fecha_cambio);
    }
}
