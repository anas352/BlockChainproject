<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockchainAddTx extends Command
{
    protected $signature = 'blockchain:add-tx {sender} {recipient} {amount}';
    protected $description = 'Add a new transaction to the pending transactions pool';

    public function handle(): void
    {
        $blockchain = Cache::get('blockchain');

        if (!$blockchain) {
            $this->error('Blockchain not initialized. Please run "php artisan blockchain:init" first.');
            return;
        }

        $sender = $this->argument('sender');
        $recipient = $this->argument('recipient');
        $amount = (float)$this->argument('amount');

        if ($amount <= 0) {
            $this->error('Transaction amount must be positive.');
            return;
        }

        $transaction = $blockchain->addTransaction($sender, $recipient, $amount);
        Cache::put('blockchain', $blockchain);

        $this->info('Transaction added to pending pool:');
        $this->line("  From: <fg=yellow>{$transaction->sender}</>");
        $this->line("  To: <fg=yellow>{$transaction->recipient}</>");
        $this->line("  Amount: <fg=green>{$transaction->amount}</>");
        $this->line("Pending transactions: <fg=yellow>{$blockchain->getPendingTransactions()->count()}</>");
    }
}
