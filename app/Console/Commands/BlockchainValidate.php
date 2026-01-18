<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockchainValidate extends Command
{
    protected $signature = 'blockchain:validate';
    protected $description = 'Validate the integrity of the blockchain';

    public function handle(): void
    {
        $blockchain = Cache::get('blockchain');

        if (!$blockchain) {
            $this->error('Blockchain not initialized. Please run "php artisan blockchain:init" first.');
            return;
        }

        $this->info('Validating blockchain...');

        if ($blockchain->isValid()) {
            $this->info("Blockchain is VALID ({$blockchain->getChain()->count()} blocks)");
        } else {
            $this->error('Blockchain is INVALID');
        }
    }
}
