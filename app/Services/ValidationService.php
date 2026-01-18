<?php

namespace App\Services;

use App\Models\Block;
use App\Models\Blockchain;

class ValidationService
{
    public function __construct(private readonly HashService $hashService)
    {
    }

    public function validateChain(Blockchain $blockchain): bool
    {
        $chain = $blockchain->getChain();

        foreach ($chain as $i => $currentBlock) {
            if ($i === 0) { // Genesis block
                if ($currentBlock->index !== 0) {
                    return false;
                }
                if ($currentBlock->previousHash !== str_repeat('0', 64)) {
                    return false;
                }
            } else {
                $previousBlock = $chain[$i - 1];

                // Check hash integrity
                if ($currentBlock->hash !== $currentBlock->calculateHash($this->hashService)) {
                    return false;
                }

                // Check chain link
                if ($currentBlock->previousHash !== $previousBlock->hash) {
                    return false;
                }

                // Check difficulty
                if (!str_starts_with($currentBlock->hash, str_repeat('0', $blockchain->difficulty))) {
                    return false;
                }
            }
        }

        return true;
    }
}
