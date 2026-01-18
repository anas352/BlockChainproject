<?php

namespace Tests\Unit;

use App\Models\Block;
use App\Models\Transaction;
use App\Services\HashService;
use Tests\TestCase;

class BlockTest extends TestCase
{
    private HashService $hashService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hashService = new HashService();
    }

    public function test_hash_calculation(): void
    {
        $block = new Block(
            index: 1,
            timestamp: 1674000000,
            transactions: [Transaction::create('Alice', 'Bob', 50, 1674000000)],
            previousHash: 'previous_hash',
            nonce: 42
        );

        $hash = $block->calculateHash($this->hashService);

        $this->assertNotEmpty($hash);
        $this->assertEquals(64, strlen($hash));
    }

    public function test_hash_changes_with_nonce(): void
    {
        $block = new Block(
            index: 1,
            timestamp: 1674000000,
            transactions: [],
            previousHash: 'previous_hash'
        );

        $hash1 = $block->calculateHash($this->hashService);

        $block->nonce = 1;
        $hash2 = $block->calculateHash($this->hashService);

        $this->assertNotEquals($hash1, $hash2);
    }
}
