<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockchainMine extends Command
{
    protected $signature = 'blockchain:mine';
    protected $description = 'Mine a new block with the pending transactions';

    public function handle(): void
    {
        $blockchain = Cache::get('blockchain');

        if (!$blockchain) {
            $this->error('Blockchain not initialized. Please run "php artisan blockchain:init" first.');
            return;
        }

        if ($blockchain->getPendingTransactions()->isEmpty()) {
            $this->info('No pending transactions to mine.');
            return;
        }

        $this->info('Mining a new block...');

        $startTime = microtime(true);
        $minedBlock = $blockchain->mineBlock();
        $endTime = microtime(true);

        Cache::put('blockchain', $blockchain);

        $duration = round($endTime - $startTime, 2);

        $this->info("Block mined successfully in {$duration} seconds!");
        $this->line("  Index: <fg=yellow>{$minedBlock->index}</>");
        $this->line("  Hash: <fg=yellow>{$minedBlock->hash}</>");
        $this->line("  Nonce: <fg=yellow>{$minedBlock->nonce}</> (iterations)");
        $transactionCount = count($minedBlock->transactions);
        $this->line("  Transactions: <fg=yellow>{$transactionCount}</>");
    }
}
