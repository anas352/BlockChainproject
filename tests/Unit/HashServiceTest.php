<?php

namespace Tests\Unit;

use App\Services\HashService;
use Tests\TestCase;

class HashServiceTest extends TestCase
{
    public function test_sha256_output_format(): void
    {
        $hashService = new HashService();
        $data = ['test' => 'data'];
        $hash = $hashService->hash($data);

        $this->assertIsString($hash);
        $this->assertEquals(64, strlen($hash));
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $hash);
    }

    public function test_hash_is_deterministic(): void
    {
        $hashService = new HashService();
        $data = ['a' => 1, 'b' => 2];

        $hash1 = $hashService->hash($data);
        $hash2 = $hashService->hash($data);

        $this->assertEquals($hash1, $hash2);
    }
}
