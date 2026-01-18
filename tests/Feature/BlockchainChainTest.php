<?php

namespace Tests\Feature;

use App\Models\Blockchain;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class BlockchainChainTest extends TestCase
{
    protected function tearDown(): void
    {
        Cache::forget('blockchain');
        parent::tearDown();
    }

    public function test_genesis_block_is_created_on_init(): void
    {
        Artisan::call('blockchain:init');
        $blockchain = Cache::get('blockchain');

        $this->assertInstanceOf(Blockchain::class, $blockchain);
        $this->assertEquals(1, $blockchain->getChain()->count());
        $genesisBlock = $blockchain->getLatestBlock();
        $this->assertEquals(0, $genesisBlock->index);
        $this->assertEquals(str_repeat('0', 64), $genesisBlock->previousHash);
    }

    public function test_hash_linking_between_blocks(): void
    {
        Artisan::call('blockchain:init');
        $blockchain = Cache::get('blockchain');

        // Add a transaction to be mined
        $blockchain->addTransaction('Alice', 'Bob', 50);
        Cache::put('blockchain', $blockchain);

        $genesisBlock = $blockchain->getLatestBlock();

        Artisan::call('blockchain:mine');
        $blockchain = Cache::get('blockchain');

        $this->assertEquals(2, $blockchain->getChain()->count());
        $newBlock = $blockchain->getLatestBlock();

        $this->assertEquals($genesisBlock->hash, $newBlock->previousHash);
        $this->assertEquals($genesisBlock->index + 1, $newBlock->index);
    }
}
