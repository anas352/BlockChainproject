<?php

namespace App\Console\Commands;

use App\Models\Blockchain;
use App\Services\HashService;
use App\Services\MiningService;
use App\Services\ValidationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockchainInit extends Command
{
    protected $signature = 'blockchain:init {--difficulty=2}';
    protected $description = 'Initialize a new blockchain with a specific difficulty';

    public function handle(HashService $hashService, MiningService $miningService, ValidationService $validationService): void
    {
        $difficulty = (int)$this->option('difficulty');

        // Clear the old blockchain from cache
        Cache::forget('blockchain');

        // Create a new blockchain instance
        $blockchain = new Blockchain($difficulty, $hashService, $miningService, $validationService);

        // Store the new blockchain in the cache
        Cache::put('blockchain', $blockchain);

        $this->info('Blockchain initialized!');
        $this->line("Difficulty: <fg=yellow>{$blockchain->difficulty}</>");
        $this->line("Genesis block created with hash: <fg=yellow>{$blockchain->getLatestBlock()->hash}</>");
    }
}
