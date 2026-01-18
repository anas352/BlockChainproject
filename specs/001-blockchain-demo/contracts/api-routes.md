# API Routes: Blockchain Demo

**Feature**: 001-blockchain-demo
**Date**: 2026-01-18

## Web Routes (routes/web.php)

### Dashboard

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/` | `BlockchainController@index` | Main dashboard showing chain state |

**Response**: HTML page displaying:
- Chain validity status
- Block count and difficulty
- List of all blocks (expandable)
- Pending transactions count

---

### Chain Operations

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| POST | `/blockchain/init` | `BlockchainController@init` | Initialize new blockchain |
| POST | `/blockchain/transaction` | `BlockchainController@addTransaction` | Add transaction to pool |
| POST | `/blockchain/mine` | `BlockchainController@mine` | Mine pending transactions |
| POST | `/blockchain/validate` | `BlockchainController@validate` | Run chain validation |
| POST | `/blockchain/tamper/{index}` | `BlockchainController@tamper` | Demo: tamper with block data |
| POST | `/blockchain/reset` | `BlockchainController@reset` | Reset to fresh blockchain |

---

## Request/Response Specifications

### POST /blockchain/init

**Request**:
```json
{
    "difficulty": 2
}
```

| Field | Type | Required | Default | Validation |
|-------|------|----------|---------|------------|
| difficulty | int | No | 2 | 0-6 (higher values too slow for demo) |

**Response** (redirect to `/` with flash message):
```
Blockchain initialized with difficulty {difficulty}
```

---

### POST /blockchain/transaction

**Request**:
```json
{
    "sender": "Alice",
    "recipient": "Bob",
    "amount": 50.00
}
```

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| sender | string | Yes | Non-empty, max 100 chars |
| recipient | string | Yes | Non-empty, max 100 chars |
| amount | float | Yes | > 0, max 2 decimal places |

**Response** (redirect to `/` with flash message):
```
Transaction added: Alice → Bob (50.00)
```

**Errors**:
- 422: Validation failed (missing/invalid fields)

---

### POST /blockchain/mine

**Request**: Empty (no body required)

**Response** (redirect to `/` with flash message):
```
Block #{index} mined successfully! Hash: {hash} (nonce: {nonce})
```

**Errors**:
- 400: No pending transactions (optional - can mine empty block)

---

### POST /blockchain/validate

**Request**: Empty (no body required)

**Response** (redirect to `/` with flash message):
```
✓ Blockchain is valid (X blocks verified)
```
or
```
✗ Blockchain invalid at block #{index}: {reason}
```

---

### POST /blockchain/tamper/{index}

**Request**:
```json
{
    "field": "transactions",
    "value": [{"sender": "Hacker", "recipient": "Hacker", "amount": 1000000}]
}
```

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| field | string | Yes | Field to modify (transactions, timestamp) |
| value | mixed | Yes | New value for the field |

**Response** (redirect to `/` with flash message):
```
Block #{index} tampered for demonstration. Run validation to detect!
```

**Purpose**: Educational - demonstrates how validation detects tampering.

---

### POST /blockchain/reset

**Request**: Empty (no body required)

**Response** (redirect to `/` with flash message):
```
Blockchain reset to initial state
```

---

## CLI Commands (Artisan)

### blockchain:init

```bash
php artisan blockchain:init [--difficulty=2]
```

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| --difficulty | int | 2 | Mining difficulty (leading zeros) |

**Output**:
```
Blockchain initialized!
Difficulty: 2
Genesis block created with hash: 00a1b2c3...
```

---

### blockchain:add-tx

```bash
php artisan blockchain:add-tx {sender} {recipient} {amount}
```

| Argument | Type | Required | Description |
|----------|------|----------|-------------|
| sender | string | Yes | Transaction sender |
| recipient | string | Yes | Transaction recipient |
| amount | float | Yes | Amount to transfer |

**Output**:
```
Transaction added to pending pool:
  From: Alice
  To: Bob
  Amount: 50.00
Pending transactions: 3
```

---

### blockchain:mine

```bash
php artisan blockchain:mine
```

**Output**:
```
Mining block #2...
Found valid hash after 847 iterations
Block mined successfully!
  Index: 2
  Hash: 00f8e7d6...
  Nonce: 847
  Transactions: 3
```

---

### blockchain:validate

```bash
php artisan blockchain:validate
```

**Output (valid)**:
```
Validating blockchain...
  Block #0 (genesis): ✓
  Block #1: ✓
  Block #2: ✓
Blockchain is VALID (3 blocks)
```

**Output (invalid)**:
```
Validating blockchain...
  Block #0 (genesis): ✓
  Block #1: ✗ Hash mismatch
    Expected: 00a1b2c3...
    Actual: 7f8e9d0a...
Blockchain is INVALID
```

---

### blockchain:show

```bash
php artisan blockchain:show [--json]
```

| Option | Description |
|--------|-------------|
| --json | Output as JSON instead of formatted text |

**Output (text)**:
```
=== Blockchain State ===
Difficulty: 2
Valid: Yes
Blocks: 3

Block #0 (Genesis)
  Hash: 00...
  Transactions: 0

Block #1
  Hash: 00...
  Previous: 00... (Genesis)
  Transactions: 2
    - Alice → Bob: 50.00
    - Carol → Dave: 25.00

Block #2
  Hash: 00...
  Previous: 00... (Block #1)
  Transactions: 1
    - Eve → Frank: 100.00

Pending Transactions: 0
```

**Output (JSON)**:
```json
{
    "difficulty": 2,
    "valid": true,
    "chain": [...],
    "pendingTransactions": []
}
```
