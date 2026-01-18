<?php

namespace App\Models;

use App\Services\HashService;
use App\Services\MiningService;
use App\Services\ValidationService;
use Illuminate\Support\Collection;

class Blockchain
{
    public Collection $chain;
    public Collection $pendingTransactions;

    public function __construct(
        public int $difficulty,
        private readonly HashService $hashService,
        private readonly MiningService $miningService,
        private readonly ValidationService $validationService
    ) {
        $this->chain = new Collection();
        $this->pendingTransactions = new Collection();
        $this->createGenesisBlock();
    }

    private function createGenesisBlock(): void
    {
        $genesisBlock = new Block(
            index: 0,
            timestamp: time(),
            transactions: [],
            previousHash: str_repeat('0', 64)
        );
        $genesisBlock->hash = $genesisBlock->calculateHash($this->hashService);
        $this->chain->add($genesisBlock);
    }

    public function getChain(): Collection
    {
        return $this->chain;
    }

    public function getPendingTransactions(): Collection
    {
        return $this->pendingTransactions;
    }

    public function getLatestBlock(): Block
    {
        return $this->chain->last();
    }

    public function addTransaction(string $sender, string $recipient, float $amount): Transaction
    {
        $transaction = Transaction::create($sender, $recipient, $amount);
        $this->pendingTransactions->add($transaction);
        return $transaction;
    }

    public function mineBlock(): ?Block
    {
        if ($this->pendingTransactions->isEmpty()) {
            return null;
        }

        $latestBlock = $this->getLatestBlock();
        $newBlock = new Block(
            index: $latestBlock->index + 1,
            timestamp: time(),
            transactions: $this->pendingTransactions->all(),
            previousHash: $latestBlock->hash
        );

        $minedBlock = $this->miningService->mine($newBlock, $this->difficulty);
        $this->chain->add($minedBlock);
        $this->pendingTransactions = new Collection();

        return $minedBlock;
    }

    public function isValid(): bool
    {
        return $this->validationService->validateChain($this);
    }

    public function tamperBlock(int $index, array $newData): void
    {
        if ($this->chain->has($index)) {
            $block = $this->chain->get($index);
            // This is a simplistic tamper. A real attack would be more sophisticated.
            $block->transactions = [Transaction::create($newData['sender'], $newData['recipient'], (float)$newData['amount'])];
        }
    }

    public function setDifficulty(int $difficulty): void
    {
        $this->difficulty = $difficulty;
    }
}
