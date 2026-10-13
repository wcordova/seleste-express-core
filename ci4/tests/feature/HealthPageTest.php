<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class HealthPageTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHealthJsonNoExponeSecretosYCi3SigueVivo(): void
    {
        $result = $this->get('health');
        $result->assertOK();

        $payload = json_decode($result->response()->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('seleste-express-ci4', $payload['app']);
        $this->assertSame('still-live', $payload['ci3']);
        $this->assertSame('E2', $payload['stage']);
        $this->assertSame('beagle', $payload['ui']);
        $this->assertContains($payload['database'], ['ok', 'unavailable']);
        $this->assertArrayNotHasKey('password', $payload);
        $this->assertArrayNotHasKey('username', $payload);
    }

    public function testRaizRedirigeALogin(): void
    {
        $result = $this->get('/');
        $result->assertRedirectTo(site_url('login'));
    }
}
