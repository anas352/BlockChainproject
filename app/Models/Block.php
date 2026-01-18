<?php

namespace App\Models;

use App\Services\HashService;

/**
 * Represents a single block in the blockchain.
 * A block contains a set of transactions, a timestamp, and a reference to the previous block.
 */
class Block
{
    /**
     * The SHA-256 hash of the block's contents. It's calculated after mining.
     * This hash uniquely identifies the block and ensures its integrity.
     */
    public string $hash;

    /**
     * @param int $index The position of the block in the chain (e.g., 0 for the genesis block).
     * @param int $timestamp The time the block was created (Unix timestamp).
     * @param array $transactions The list of transactions included in this block.
     * @param string $previousHash The hash of the preceding block in the chain, linking them together.
     * @param int $nonce A number found during the mining process (Proof of Work). It's adjusted until the block's hash meets the difficulty target.
     */
    public function __construct(
        public readonly int $index,
        public readonly int $timestamp,
        public array $transactions,
        public readonly string $previousHash,
        public int $nonce = 0
    ) {
        // The hash is calculated after a valid nonce is found (mining).
        $this->hash = '';
    }

    /**
     * Calculates the SHA-256 hash of the block.
     * The hash is based on all the block's data, including the nonce.
     * Any change in the block's data will result in a different hash.
     */
    public function calculateHash(HashService $hashService): string
    {
        $transactionsData = array_map(fn(Transaction $tx) => $tx->toArray(), $this->transactions);

        $data = [
            'index' => $this->index,
            'timestamp' => $this->timestamp,
            'transactions' => $transactionsData,
            'previousHash' => $this->previousHash,
            'nonce' => $this->nonce,
        ];

        return $hashService->hash($data);
    }

    public function toArray(): array
    {
        return [
            'index' => $this->index,
            'timestamp' => $this->timestamp,
            'transactions' => array_map(fn(Transaction $tx) => $tx->toArray(), $this->transactions),
            'previousHash' => $this->previousHash,
            'nonce' => $this->nonce,
            'hash' => $this->hash,
        ];
    }
}
