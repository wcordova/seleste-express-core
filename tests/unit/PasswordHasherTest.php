<?php

declare(strict_types=1);

use App\Libraries\PasswordHasher;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PasswordHasherTest extends CIUnitTestCase
{
    public function testVerificaSha1Legado(): void
    {
        $hasher = new PasswordHasher();
        $this->assertTrue($hasher->verify('secret', sha1('secret')));
        $this->assertFalse($hasher->verify('otra', sha1('secret')));
    }

    public function testHashModernoCabeEnVarchar255YNoEn45(): void
    {
        $hash = (new PasswordHasher())->hash('moderna');
        $this->assertGreaterThan(45, strlen($hash));
        $this->assertLessThanOrEqual(255, strlen($hash));
        $this->assertStringStartsWith('$2y$', $hash);
    }

    public function testVerificaPasswordHash(): void
    {
        $hasher = new PasswordHasher();
        $stored = $hasher->hash('moderna');
        $this->assertTrue($hasher->verify('moderna', $stored));
        $this->assertFalse($hasher->verify('otra', $stored));
    }

    public function testCandidatosIncluyenBase64YPlano(): void
    {
        $hasher = new PasswordHasher();
        $posted = base64_encode('secret');
        $cands  = $hasher->candidatesFromPosted($posted);
        $this->assertContains('secret', $cands);
        $this->assertContains($posted, $cands);
    }
}
