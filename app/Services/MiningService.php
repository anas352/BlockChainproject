<?php

namespace App\Services;

use App\Models\Block;

class MiningService
{
    public function __construct(private readonly HashService $hashService)
    {
    }

    public function mine(Block $block, int $difficulty): Block
    {
        $target = str_repeat('0', $difficulty);

        while (true) {
            $hash = $block->calculateHash($this->hashService);
            if (str_starts_with($hash, $target)) {
                $block->hash = $hash;
                return $block;
            }
            $block->nonce++;
        }
    }
}
