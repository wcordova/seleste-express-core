<?php

declare(strict_types=1);

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class OpenApiFeatureTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLaEspecificacionYSwaggerEstanPublicados(): void
    {
        $spec = $this->get('api/openapi.yaml');
        $spec->assertOK();
        $body = $spec->response()->getBody();
        $this->assertStringContainsString('application/yaml', (string) $spec->response()->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('openapi: 3.0.3', $body);

        foreach ([
            '/api/v1/auth/login',
            '/api/v1/auth/logout',
            '/api/v1/auth/me',
            '/api/v1/ciudades',
            '/api/v1/tipos-producto',
            '/api/v1/productos',
            '/api/v1/tarifa/{producto}/{ciudad}',
            '/api/v1/tipo-cambio',
            '/api/v1/clientes',
            '/api/v1/clientes/{id}',
            '/api/v1/embarques',
            '/api/v1/embarques/{id}',
            '/api/v1/embarques/{id}/cerrar',
            '/api/v1/ordenes',
            '/api/v1/ordenes/{id}',
            '/api/v1/ordenes/{id}/items',
            '/api/v1/ordenes/{id}/items/{item}',
            '/api/v1/ordenes/{id}/completar',
            '/api/v1/ordenes/{id}/cancelar',
            '/api/v1/ordenes/{id}/pdf',
        ] as $path) {
            $this->assertStringContainsString($path . ':', $body);
        }

        $ui = $this->get('api/docs');
        $ui->assertOK();
        $html = $ui->response()->getBody();
        $this->assertStringContainsString('swagger-ui-bundle.js', $html);
        $this->assertStringContainsString('api/openapi.yaml', $html);
    }
}
