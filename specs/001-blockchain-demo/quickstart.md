# Quickstart: Blockchain Demo

**Feature**: 001-blockchain-demo
**Date**: 2026-01-18

## Prerequisites

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ (for Tailwind CSS build)

## Setup

### 1. Create Laravel Project

```bash
composer create-project laravel/laravel blockchain-demo
cd blockchain-demo
```

### 2. Install Tailwind CSS

```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

Configure `tailwind.config.js`:
```javascript
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],
    theme: {
        extend: {},
    },
    plugins: [],
}
```

Add to `resources/css/app.css`:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

### 3. Build Assets

```bash
npm run build
```

### 4. Start Development Server

```bash
php artisan serve
```

Visit http://localhost:8000

---

## CLI Usage

### Initialize Blockchain

```bash
php artisan blockchain:init --difficulty=2
```

### Add Transactions

```bash
php artisan blockchain:add-tx Alice Bob 50
php artisan blockchain:add-tx Carol Dave 25
php artisan blockchain:add-tx Eve Frank 100
```

### Mine Block

```bash
php artisan blockchain:mine
```

### View Chain

```bash
php artisan blockchain:show
php artisan blockchain:show --json
```

### Validate Chain

```bash
php artisan blockchain:validate
```

---

## Web UI Usage

1. Open http://localhost:8000
2. Click "Initialize Blockchain" (or it auto-initializes)
3. Use the "Add Transaction" form to create transactions
4. Click "Mine Block" to mine pending transactions
5. View the blockchain visualization
6. Use "Tamper" button on any block to demonstrate validation
7. Click "Validate" to detect tampering

---

## Example Session

```bash
# Terminal 1: Start server
php artisan serve

# Terminal 2: CLI operations
php artisan blockchain:init --difficulty=2
# Output: Blockchain initialized! Difficulty: 2

php artisan blockchain:add-tx Alice Bob 50
# Output: Transaction added. Pending: 1

php artisan blockchain:add-tx Carol Dave 25
# Output: Transaction added. Pending: 2

php artisan blockchain:mine
# Output: Block #1 mined! Hash: 00f8... Nonce: 423

php artisan blockchain:show
# Output: Shows full chain state

php artisan blockchain:validate
# Output: Blockchain is VALID (2 blocks)
```

---

## Running Tests

```bash
# All tests
php artisan test

# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

# With coverage
php artisan test --coverage
```

---

## Project Structure After Implementation

```
blockchain-demo/
├── app/
│   ├── Models/
│   │   ├── Block.php
│   │   ├── Transaction.php
│   │   └── Blockchain.php
│   ├── Services/
│   │   ├── HashService.php
│   │   ├── MiningService.php
│   │   └── ValidationService.php
│   ├── Http/Controllers/
│   │   └── BlockchainController.php
│   └── Console/Commands/
│       ├── BlockchainInit.php
│       ├── BlockchainAddTx.php
│       ├── BlockchainMine.php
│       ├── BlockchainValidate.php
│       └── BlockchainShow.php
├── resources/views/blockchain/
│   ├── index.blade.php
│   └── partials/
│       ├── block.blade.php
│       └── transaction.blade.php
├── routes/
│   └── web.php
└── tests/
    ├── Unit/
    │   ├── BlockTest.php
    │   ├── TransactionTest.php
    │   ├── HashServiceTest.php
    │   └── MiningServiceTest.php
    └── Feature/
        ├── BlockchainValidationTest.php
        └── BlockchainCommandsTest.php
```

---

## Key Concepts Demonstrated

| Concept | Where to See It |
|---------|-----------------|
| Block Structure | `app/Models/Block.php` |
| SHA-256 Hashing | `app/Services/HashService.php` |
| Proof of Work | `app/Services/MiningService.php` |
| Chain Linking | `Blockchain::minePendingTransactions()` |
| Tamper Detection | `app/Services/ValidationService.php` |
| Genesis Block | `Blockchain::__construct()` |
