# Blockchain Demo

An educational blockchain demonstration built with PHP/Laravel that showcases core blockchain concepts including blocks, transactions, SHA-256 hashing, Proof of Work mining, chain linking, and tamper detection.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Architecture](#architecture)
- [Requirements](#requirements)
- [Installation](#installation)
- [Running the Project](#running-the-project)
- [CLI Commands](#cli-commands)
- [Web Interface](#web-interface)
- [Code Reference](#code-reference)
- [Video Recording Scenario](#video-recording-scenario)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)

---

## Overview

This project demonstrates how blockchain technology works through an interactive web interface and CLI commands. It implements a simplified blockchain with:

- **Blocks** containing transactions and cryptographic hashes
- **SHA-256 hashing** for data integrity
- **Proof of Work** mining with configurable difficulty
- **Chain linking** where each block references the previous block's hash
- **Tamper detection** that identifies when data has been modified

---

## Features

| Feature | Description |
|---------|-------------|
| Block Creation | Create blocks with transactions, timestamp, and cryptographic hash |
| Transaction Pool | Add transactions to a pending pool before mining |
| Proof of Work Mining | Find a nonce that produces a hash with required leading zeros |
| Chain Linking | Each block's `previousHash` points to the prior block's hash |
| Validation | Verify chain integrity by checking all hashes and links |
| Tamper Detection | Demonstrates how modifying data breaks the chain |
| Configurable Difficulty | Set mining difficulty (number of leading zeros required) |
| Persistence | Blockchain state persisted via Laravel Cache |

---

## Architecture

```
app/
├── Models/
│   ├── Block.php           # Block structure with hash calculation
│   ├── Blockchain.php      # Chain management and operations
│   └── Transaction.php     # Transaction data structure
├── Services/
│   ├── HashService.php     # SHA-256 hashing
│   ├── MiningService.php   # Proof of Work implementation
│   └── ValidationService.php # Chain integrity validation
├── Http/Controllers/
│   └── BlockchainController.php # Web UI endpoints
├── Console/Commands/
│   ├── BlockchainInit.php      # Initialize blockchain
│   ├── BlockchainAddTx.php     # Add transaction
│   ├── BlockchainMine.php      # Mine new block
│   ├── BlockchainValidate.php  # Validate chain
│   └── BlockchainShow.php      # Display blockchain
└── Providers/
    └── AppServiceProvider.php  # Dependency injection setup

resources/views/blockchain/
├── index.blade.php         # Main dashboard
└── partials/
    ├── block.blade.php     # Block display component
    └── transaction.blade.php # Transaction display

routes/
└── web.php                 # Web routes
```

---

## Requirements

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x
- **npm** >= 9.x

---

## Installation

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd BlockChainproject
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Install Node.js Dependencies

```bash
npm install
```

### Step 5: Build Frontend Assets

```bash
npm run build
```

### Step 6: Verify Installation

```bash
# Run tests to verify everything works
php artisan test
```

Expected output: `18 passed (46 assertions)`

---

## Running the Project

### Start the Development Server

```bash
php artisan serve
```

Then open your browser to: **http://localhost:8000**

### Alternative: Run with Vite Dev Server (Hot Reload)

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

---

## CLI Commands

The blockchain can be operated entirely via command line:

### Initialize Blockchain

```bash
php artisan blockchain:init --difficulty=2
```

Creates a new blockchain with genesis block. Difficulty controls mining complexity (default: 2).

### Add Transaction

```bash
php artisan blockchain:add-tx Alice Bob 50
```

Adds a transaction from Alice to Bob for 50 units to the pending pool.

### Mine Block

```bash
php artisan blockchain:mine
```

Mines all pending transactions into a new block using Proof of Work.

### Validate Chain

```bash
php artisan blockchain:validate
```

Checks the integrity of the entire blockchain.

### Show Blockchain

```bash
php artisan blockchain:show
php artisan blockchain:show --json
```

Displays the current blockchain state (text or JSON format).

---

## Web Interface

### Routes

| Method | URL | Action |
|--------|-----|--------|
| GET | `/` | Dashboard - view blockchain and forms |
| POST | `/blockchain/init` | Initialize blockchain with difficulty |
| POST | `/blockchain/transaction` | Add new transaction |
| POST | `/blockchain/mine` | Mine pending transactions |
| POST | `/blockchain/validate` | Validate chain integrity |
| POST | `/blockchain/tamper/{index}` | Tamper with block (demo only) |
| POST | `/blockchain/reset` | Reset entire blockchain |

### Dashboard Sections

1. **Status Bar**: Shows validity, difficulty, block count, pending transactions
2. **Blocks Display**: Visual chain with hash links
3. **Pending Transactions**: Transactions waiting to be mined
4. **Control Forms**: Initialize, add transaction, mine, validate, reset

---

## Code Reference

### Models

#### `Transaction` (`app/Models/Transaction.php`)

Represents a value transfer between parties.

| Property | Type | Description |
|----------|------|-------------|
| `sender` | string | Sender identifier |
| `recipient` | string | Recipient identifier |
| `amount` | float | Transfer amount |
| `timestamp` | int | Unix timestamp |

**Key Methods:**
- `Transaction::create($sender, $recipient, $amount)` - Factory method with auto-timestamp
- `toArray()` - Serializes transaction for hashing

---

#### `Block` (`app/Models/Block.php`)

Represents a single block in the blockchain.

| Property | Type | Description |
|----------|------|-------------|
| `index` | int | Position in chain (0 = genesis) |
| `timestamp` | int | Block creation time |
| `transactions` | array | List of Transaction objects |
| `previousHash` | string | Hash of previous block |
| `nonce` | int | Proof of Work solution |
| `hash` | string | SHA-256 hash of block |

**Key Methods:**
- `calculateHash(HashService $hashService)` - Computes SHA-256 hash of all block data

---

#### `Blockchain` (`app/Models/Blockchain.php`)

Main blockchain manager that handles all operations.

| Property | Type | Description |
|----------|------|-------------|
| `chain` | Collection | List of Block objects |
| `pendingTransactions` | Collection | Unmined transactions |
| `difficulty` | int | Required leading zeros |

**Key Methods:**
- `createGenesisBlock()` - Creates initial block with index 0
- `getChain()` - Returns all blocks
- `getLatestBlock()` - Returns most recent block
- `getPendingTransactions()` - Returns unmined transactions
- `addTransaction($sender, $recipient, $amount)` - Adds to pending pool
- `mineBlock()` - Mines pending transactions into new block
- `isValid()` - Validates entire chain
- `tamperBlock($index, $newData)` - Modifies block data (demo)
- `setDifficulty($difficulty)` - Changes mining difficulty

---

### Services

#### `HashService` (`app/Services/HashService.php`)

Handles SHA-256 cryptographic hashing.

**Key Methods:**
- `hash(array $data)` - JSON-encodes data and returns SHA-256 hash

```php
// Example: Produces 64-character hex string
$hash = $hashService->hash(['index' => 1, 'data' => 'test']);
// Output: "a1b2c3d4..."
```

---

#### `MiningService` (`app/Services/MiningService.php`)

Implements Proof of Work mining algorithm.

**Key Methods:**
- `mine(Block $block, int $difficulty)` - Increments nonce until hash meets target

```php
// Mining process:
// 1. Calculate hash of block
// 2. Check if hash starts with N zeros (difficulty)
// 3. If not, increment nonce and repeat
// 4. Return block with valid hash
```

---

#### `ValidationService` (`app/Services/ValidationService.php`)

Validates blockchain integrity.

**Key Methods:**
- `validateChain(Blockchain $blockchain)` - Checks all blocks and links

**Validation Steps:**
1. Genesis block has index 0 and previousHash of 64 zeros
2. Each block's hash matches recalculated hash
3. Each block's previousHash matches previous block's hash
4. Each hash meets difficulty requirement

---

### Controller

#### `BlockchainController` (`app/Http/Controllers/BlockchainController.php`)

Handles all web UI requests.

| Method | Route | Description |
|--------|-------|-------------|
| `index()` | GET `/` | Render dashboard |
| `init()` | POST `/blockchain/init` | Initialize blockchain |
| `addTransaction()` | POST `/blockchain/transaction` | Add transaction |
| `mine()` | POST `/blockchain/mine` | Mine block |
| `validate()` | POST `/blockchain/validate` | Validate chain |
| `tamper()` | POST `/blockchain/tamper/{index}` | Tamper demo |
| `reset()` | POST `/blockchain/reset` | Reset blockchain |

---

### CLI Commands

| Command Class | Artisan Command | Description |
|---------------|-----------------|-------------|
| `BlockchainInit` | `blockchain:init --difficulty=N` | Initialize chain |
| `BlockchainAddTx` | `blockchain:add-tx {sender} {recipient} {amount}` | Add transaction |
| `BlockchainMine` | `blockchain:mine` | Mine pending transactions |
| `BlockchainValidate` | `blockchain:validate` | Validate chain |
| `BlockchainShow` | `blockchain:show --json` | Display chain |

---

## Video Recording Scenario

Follow this step-by-step scenario to demonstrate all blockchain features:

### Scene 1: Initialize the Blockchain (30 seconds)

1. Open browser to `http://localhost:8000`
2. Show the empty dashboard
3. Click **"Initialize Blockchain"** with difficulty 2
4. **Explain**: "Every blockchain starts with a genesis block - Block #0"
5. Point out the hash starting with "00" (meeting difficulty 2)

### Scene 2: Add Transactions (1 minute)

1. Fill the transaction form:
   - Sender: `Alice`
   - Recipient: `Bob`
   - Amount: `50`
2. Click **"Add Transaction"**
3. **Explain**: "Transactions go to a pending pool - they're not permanent yet"
4. Add 2 more transactions:
   - `Carol` -> `Dave`: `25`
   - `Eve` -> `Frank`: `100`
5. Point out "Pending Transactions: 3"

### Scene 3: Mine a Block (1 minute)

1. Click **"Mine Block"**
2. Wait for mining to complete (~2 seconds at difficulty 2)
3. **Explain**: "Mining finds a nonce that makes the hash start with '00'"
4. Show Block #1 with:
   - Hash starting with "00"
   - Previous Hash pointing to Block #0
   - All 3 transactions inside
   - Nonce showing iterations needed

### Scene 4: Build the Chain (1 minute)

1. Add 2 more transactions:
   - `Alice` -> `Charlie`: `35`
   - `Bob` -> `Alice`: `10`
2. Mine another block
3. **Explain**: "Notice Block #2's Previous Hash matches Block #1's Hash"
4. Show the visual chain link
5. Click **"Validate"** - shows "Blockchain is valid"

### Scene 5: Demonstrate Tamper Detection (1.5 minutes)

1. **Explain**: "Now let's see what happens if someone tries to change data"
2. Click **"Tamper"** on Block #1
3. Notice the tampering message
4. Click **"Validate"**
5. **Explain**: "The chain is now INVALID! The tampered block's hash changed, but Block #2 still references the old hash"
6. Show the error message
7. **Explain**: "This is why blockchain is secure - you can't change history without breaking the chain"

### Scene 6: Reset and Difficulty Demo (1 minute)

1. Click **"Reset Blockchain"**
2. Initialize with difficulty 1
3. Add a transaction and mine
4. **Explain**: "Notice mining was faster - only 1 leading zero required"
5. Reset and try difficulty 3
6. Mine again
7. **Explain**: "Higher difficulty = more security but slower mining"

### Total Runtime: ~6 minutes

---

## Testing

### Run All Tests

```bash
php artisan test
```

### Test Files

| Test File | Description |
|-----------|-------------|
| `tests/Unit/BlockTest.php` | Block hash calculation |
| `tests/Unit/TransactionTest.php` | Transaction creation and serialization |
| `tests/Unit/HashServiceTest.php` | SHA-256 hashing |
| `tests/Unit/MiningServiceTest.php` | Proof of Work mining |
| `tests/Feature/BlockchainChainTest.php` | Chain linking |
| `tests/Feature/TransactionFlowTest.php` | Transaction workflow |
| `tests/Feature/BlockchainValidationTest.php` | Validation and tamper detection |
| `tests/Feature/DifficultyTest.php` | Difficulty configuration |
| `tests/Feature/WebUITest.php` | Web interface |

---

## Troubleshooting

### Page won't load

```bash
# Rebuild assets
npm run build

# Restart server
php artisan serve
```

### "Vite manifest not found" error

```bash
npm install
npm run build
```

### Mining is instant (too fast)

Increase difficulty when initializing:
```bash
php artisan blockchain:init --difficulty=3
```

### Tests failing

```bash
# Clear config cache
php artisan config:clear

# Run tests
php artisan test
```

### Styling looks wrong

```bash
# Rebuild Tailwind CSS
npm run build
```

---

## Quick Reference

### Key Blockchain Concepts Demonstrated

| Concept | Implementation |
|---------|----------------|
| **Genesis Block** | `Blockchain::createGenesisBlock()` - Index 0, previousHash = 64 zeros |
| **Proof of Work** | `MiningService::mine()` - Increment nonce until hash meets target |
| **Hash Linking** | `Block::previousHash` = previous block's `hash` |
| **SHA-256** | `HashService::hash()` - PHP's native `hash('sha256', ...)` |
| **Tamper Detection** | `ValidationService::validateChain()` - Recalculate and compare hashes |
| **Difficulty** | Number of leading zeros required in hash (e.g., difficulty 2 = "00...") |

### Mining Time by Difficulty

| Difficulty | Leading Zeros | Approximate Time |
|------------|---------------|------------------|
| 1 | `0...` | ~0.1 seconds |
| 2 | `00...` | ~2 seconds |
| 3 | `000...` | ~10 seconds |
| 4 | `0000...` | ~30+ seconds |

---

## License

MIT License

---

## Additional Documentation

- `UI_SCENARIO.md` - Detailed UI walkthrough scenario
- `UI_QUICK_REFERENCE.md` - Quick reference for UI operations
- `specs/001-blockchain-demo/` - Specification documents
