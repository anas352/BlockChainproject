<?php

namespace App\Models;

/**
 * Represents a transaction between two parties.
 * A transaction contains a sender, recipient, amount, and timestamp.
 * The timestamp is automatically generated if not provided during construction.
 */
class Transaction
{
    public function __construct(
        public readonly string $sender,
        public readonly string $recipient,
        public readonly float $amount,
        public readonly int $timestamp,
    ) {}

    /**
     * Static factory method to create a transaction with auto-generated timestamp.
     */
    public static function create(
        string $sender,
        string $recipient,
        float $amount,
        int $timestamp = 0
    ): self {
        return new self($sender, $recipient, $amount, $timestamp ?: time());
    }

    public function toArray(): array
    {
        return [
            'sender' => $this->sender,
            'recipient' => $this->recipient,
            'amount' => $this->amount,
            'timestamp' => $this->timestamp,
        ];
    }
}
