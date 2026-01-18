<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TransactionFlowTest extends TestCase
{
    protected function tearDown(): void
    {
        Cache::forget('blockchain');
        parent::tearDown();
    }

    public function test_add_transaction_and_mine_it(): void
    {
        Artisan::call('blockchain:init');
        $blockchain = Cache::get('blockchain');
        $this->assertEquals(0, $blockchain->getPendingTransactions()->count());

        // Add a transaction
        Artisan::call('blockchain:add-tx', [
            'sender' => 'Alice',
            'recipient' => 'Bob',
            'amount' => 50,
        ]);
        $blockchain = Cache::get('blockchain');
        $this->assertEquals(1, $blockchain->getPendingTransactions()->count());

        // Mine the block
        Artisan::call('blockchain:mine');
        $blockchain = Cache::get('blockchain');

        // Check that pending transactions are cleared
        $this->assertEquals(0, $blockchain->getPendingTransactions()->count());

        // Check that the transaction is in the latest block
        $latestBlock = $blockchain->getLatestBlock();
        $this->assertCount(1, $latestBlock->transactions);
        $transaction = $latestBlock->transactions[0];
        $this->assertEquals('Alice', $transaction->sender);
        $this->assertEquals('Bob', $transaction->recipient);
        $this->assertEquals(50, $transaction->amount);
    }
}
