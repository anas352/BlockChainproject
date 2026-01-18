<?php

namespace App\Console\Commands;

use App\Models\Blockchain;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockchainShow extends Command
{
    protected $signature = 'blockchain:show {--json}';
    protected $description = 'Display the current state of the blockchain';

    public function handle(): void
    {
        $blockchain = Cache::get('blockchain');

        if (!$blockchain) {
            $this->error('Blockchain not initialized. Please run "php artisan blockchain:init" first.');
            return;
        }

        if ($this->option('json')) {
            $this->line($this->toJson($blockchain));
            return;
        }

        $this->displayAsTable($blockchain);
    }

    private function toJson(Blockchain $blockchain): string
    {
        $data = [
            'difficulty' => $blockchain->difficulty,
            'valid' => $blockchain->isValid(),
            'chain' => $blockchain->getChain()->map(fn ($block) => $block->toArray())->all(),
            'pendingTransactions' => $blockchain->getPendingTransactions()->map(fn ($tx) => $tx->toArray())->all(),
        ];

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    private function displayAsTable(Blockchain $blockchain): void
    {
        $this->info('=== Blockchain State ===');
        $this->line("Difficulty: <fg=yellow>{$blockchain->difficulty}</>");
        $this->line("Valid: " . ($blockchain->isValid() ? '<fg=green>Yes</>' : '<fg=red>No</>'));
        $this->line("Blocks: <fg=yellow>{$blockchain->getChain()->count()}</>");

        foreach ($blockchain->getChain() as $block) {
            $this->line('');
            $this->line("Block #<fg=yellow>{$block->index}</>" . ($block->index === 0 ? ' (Genesis)' : ''));
            $this->line("  Hash: <fg=yellow>{$block->hash}</>");
            $this->line("  Previous Hash: <fg=gray>{$block->previousHash}</>");
            $this->line("  Nonce: <fg=yellow>{$block->nonce}</>");
            $this->line("  Transactions: <fg=yellow>{$block->transactions->count()}</>");

            foreach ($block->transactions as $tx) {
                $this->line("    - {$tx->sender} -> {$tx->recipient}: <fg=green>{$tx->amount}</>");
            }
        }

        $this->line('');
        $this->info('--- Pending Transactions ---');
        $this->line("Count: <fg=yellow>{$blockchain->getPendingTransactions()->count()}</>");
        foreach ($blockchain->getPendingTransactions() as $tx) {
            $this->line("  - {$tx->sender} -> {$tx->recipient}: <fg=green>{$tx->amount}</>");
        }
    }
}
