<?php

namespace Tests\Unit;

use App\Models\Block;
use App\Services\HashService;
use App\Services\MiningService;
use Tests\TestCase;

class MiningServiceTest extends TestCase
{
    private HashService $hashService;
    private MiningService $miningService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hashService = new HashService();
        $this->miningService = new MiningService($this->hashService);
    }

    public function test_finds_valid_nonce(): void
    {
        $block = new Block(
            index: 1,
            timestamp: 1674000000,
            transactions: [],
            previousHash: 'previous_hash'
        );

        $difficulty = 2;
        $minedBlock = $this->miningService->mine($block, $difficulty);

        $this->assertInstanceOf(Block::class, $minedBlock);
        $this->assertStringStartsWith(str_repeat('0', $difficulty), $minedBlock->hash);
    }
}
