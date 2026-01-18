<?php

namespace Tests\Unit;

use App\Models\Transaction;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    public function test_transaction_creation(): void
    {
        $timestamp = time();
        $transaction = new Transaction(
            sender: 'Alice',
            recipient: 'Bob',
            amount: 50,
            timestamp: $timestamp
        );

        $this->assertEquals('Alice', $transaction->sender);
        $this->assertEquals('Bob', $transaction->recipient);
        $this->assertEquals(50, $transaction->amount);
        $this->assertEquals($timestamp, $transaction->timestamp);
    }

    public function test_transaction_serialization(): void
    {
        $timestamp = time();
        $transaction = new Transaction(
            sender: 'Alice',
            recipient: 'Bob',
            amount: 50,
            timestamp: $timestamp
        );

        $expectedArray = [
            'sender' => 'Alice',
            'recipient' => 'Bob',
            'amount' => 50,
            'timestamp' => $timestamp,
        ];

        $this->assertEquals($expectedArray, $transaction->toArray());
    }
}
