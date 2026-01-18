# Data Model: Blockchain Demo

**Feature**: 001-blockchain-demo
**Date**: 2026-01-18

## Entities

### Transaction

Represents a transfer of value between two parties.

| Field | Type | Description | Validation |
|-------|------|-------------|------------|
| sender | string | Identifier of the sending party | Required, non-empty |
| recipient | string | Identifier of the receiving party | Required, non-empty |
| amount | float | Value being transferred | Required, > 0 |
| timestamp | int | Unix timestamp when transaction was created | Auto-generated |

**Notes**:
- Sender and recipient are simple string identifiers (no wallet/key management)
- Amount is a positive float; no balance checking in this demo
- Timestamp used for ordering within pending pool

---

### Block

Represents a single unit in the blockchain containing transactions and proof of work.

| Field | Type | Description | Validation |
|-------|------|-------------|------------|
| index | int | Position in the chain (0 = genesis) | Required, >= 0 |
| timestamp | int | Unix timestamp when block was created | Auto-generated |
| transactions | Transaction[] | List of transactions in this block | Required (can be empty array) |
| previousHash | string | SHA-256 hash of the previous block | Required, 64-char hex |
| nonce | int | Proof of Work solution | Required, >= 0 |
| hash | string | SHA-256 hash of this block's contents | Computed from other fields |

**Hash Calculation**:
```
hash = SHA256(JSON({
    index,
    timestamp,
    transactions,
    previousHash,
    nonce
}))
```

**State Transitions**:
```
[Created] → [Mining] → [Mined]
                ↓
           nonce incremented
           until hash meets difficulty
```

---

### Blockchain

Represents the complete chain structure and manages operations.

| Field | Type | Description | Validation |
|-------|------|-------------|------------|
| chain | Block[] | Ordered list of blocks | Min 1 block (genesis) |
| pendingTransactions | Transaction[] | Transactions awaiting mining | Can be empty |
| difficulty | int | Number of leading zeros required | Required, >= 0 |

**Invariants**:
- `chain[0]` is always the genesis block with `previousHash = "0"` (or 64 zeros)
- For all `i > 0`: `chain[i].previousHash === chain[i-1].hash`
- For all blocks: hash meets difficulty requirement (leading zeros)

**Operations**:

| Operation | Input | Output | Side Effects |
|-----------|-------|--------|--------------|
| initialize | difficulty | Blockchain | Creates genesis block |
| addTransaction | sender, recipient, amount | Transaction | Adds to pendingTransactions |
| minePendingTransactions | - | Block | Creates new block, clears pending |
| isValid | - | boolean | None (read-only) |
| getLatestBlock | - | Block | None (read-only) |

---

### Genesis Block (Special Case)

The first block in any blockchain with predetermined values.

| Field | Value |
|-------|-------|
| index | 0 |
| timestamp | Creation time of blockchain |
| transactions | [] (empty array) |
| previousHash | "0000000000000000000000000000000000000000000000000000000000000000" |
| nonce | 0 |
| hash | Calculated from above fields |

---

## Relationships

```
┌─────────────┐
│ Blockchain  │
└──────┬──────┘
       │ contains
       ▼
┌─────────────┐      ┌─────────────┐
│   Block     │─────▶│   Block     │─────▶ ...
│  (genesis)  │      │  (index 1)  │
└──────┬──────┘      └──────┬──────┘
       │                    │
       │ contains           │ contains
       ▼                    ▼
┌─────────────┐      ┌─────────────┐
│Transaction[]│      │Transaction[]│
│  (empty)    │      │  (1 or more)│
└─────────────┘      └─────────────┘

Blockchain also has:
┌───────────────────────┐
│ pendingTransactions[] │
└───────────────────────┘
```

## Validation Rules

### Block Validation

1. **Hash Integrity**: `block.hash === calculateHash(block)`
2. **Difficulty Met**: `block.hash.startsWith('0'.repeat(difficulty))`
3. **Chain Link**: `block.previousHash === previousBlock.hash` (except genesis)
4. **Index Sequence**: `block.index === previousBlock.index + 1` (except genesis)

### Chain Validation

1. **Genesis Valid**: First block has index 0 and correct previousHash
2. **All Blocks Valid**: Each block passes Block Validation
3. **Chain Continuous**: No gaps in index sequence

### Transaction Validation (minimal for demo)

1. **Required Fields**: sender, recipient, amount all present
2. **Positive Amount**: amount > 0
3. **Non-empty Identifiers**: sender and recipient are non-empty strings

---

## PHP Class Signatures

```php
class Transaction
{
    public function __construct(
        public readonly string $sender,
        public readonly string $recipient,
        public readonly float $amount,
        public readonly int $timestamp = /* time() */
    ) {}

    public function toArray(): array;
}

class Block
{
    public function __construct(
        public readonly int $index,
        public readonly int $timestamp,
        public readonly array $transactions,
        public readonly string $previousHash,
        public int $nonce = 0,
        public string $hash = ''
    ) {}

    public function calculateHash(): string;
    public function toArray(): array;
}

class Blockchain
{
    public function __construct(
        public int $difficulty = 2
    ) {}

    public function getChain(): array;
    public function getPendingTransactions(): array;
    public function getLatestBlock(): Block;
    public function addTransaction(string $sender, string $recipient, float $amount): Transaction;
    public function minePendingTransactions(): Block;
    public function isValid(): bool;
}
```
