<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DifficultyTest extends TestCase
{
    protected function tearDown(): void
    {
        Cache::forget('blockchain');
        parent::tearDown();
    }

    public function test_difficulty_affects_hash_prefix(): void
    {
        // Test with difficulty 1
        Artisan::call('blockchain:init', ['--difficulty' => 1]);
        $blockchain = Cache::get('blockchain');
        $blockchain->addTransaction('Alice', 'Bob', 50);
        Cache::put('blockchain', $blockchain);
        Artisan::call('blockchain:mine');
        $blockchain = Cache::get('blockchain');
        $block1 = $blockchain->getLatestBlock();
        $this->assertStringStartsWith('0', $block1->hash);

        // Test with difficulty 3
        Artisan::call('blockchain:init', ['--difficulty' => 3]);
        $blockchain = Cache::get('blockchain');
        $blockchain->addTransaction('Charlie', 'Dave', 20);
        Cache::put('blockchain', $blockchain);
        Artisan::call('blockchain:mine');
        $blockchain = Cache::get('blockchain');
        $block2 = $blockchain->getLatestBlock();
        $this->assertStringStartsWith('000', $block2->hash);
    }
}
