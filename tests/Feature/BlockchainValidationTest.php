<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class BlockchainValidationTest extends TestCase
{
    protected function tearDown(): void
    {
        Cache::forget('blockchain');
        parent::tearDown();
    }

    public function test_valid_chain_passes_validation(): void
    {
        Artisan::call('blockchain:init');
        Artisan::call('blockchain:add-tx', ['sender' => 'Alice', 'recipient' => 'Bob', 'amount' => 50]);
        Artisan::call('blockchain:mine');

        Artisan::call('blockchain:validate');
        $this->assertStringContainsString('Blockchain is VALID', Artisan::output());
    }

    public function test_tampered_chain_fails_validation(): void
    {
        Artisan::call('blockchain:init');
        Artisan::call('blockchain:add-tx', ['sender' => 'Alice', 'recipient' => 'Bob', 'amount' => 50]);
        Artisan::call('blockchain:mine');

        $blockchain = Cache::get('blockchain');

        // Tamper with the block
        $blockchain->tamperBlock(1, ['sender' => 'Eve', 'recipient' => 'Mallory', 'amount' => 1000]);
        Cache::put('blockchain', $blockchain);

        $this->assertFalse($blockchain->isValid());

        Artisan::call('blockchain:validate');
        $this->assertStringContainsString('Blockchain is INVALID', Artisan::output());
    }
}
