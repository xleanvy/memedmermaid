<?php

use PHPUnit\Framework\TestCase;

final class SmokeTest extends TestCase
{
    public function testEnvironmentSecretKeyIsConfigured(): void
    {
        $apiKey = getenv('OPEN_API_KEY');
        $this->assertNotFalse($apiKey, 'OPEN_API_KEY harus tersedia di environment.');
        $this->assertNotSame('', trim((string) $apiKey), 'OPEN_API_KEY tidak boleh kosong.');
    }
}
