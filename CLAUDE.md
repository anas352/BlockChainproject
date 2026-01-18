# Claude Code Context: BlockChain Demo Project

## Project Overview

Educational blockchain demo demonstrating core blockchain concepts using PHP/Laravel.

## Technical Stack

- **Language**: PHP 8.2+ with Laravel 11.x
- **Framework**: Laravel Framework
- **Database**: SQLite (optional persistence) or in-memory array storage
- **Testing**: PHPUnit
- **Frontend**: Blade templates with Tailwind CSS
- **Project Type**: Web application with CLI commands

## Current Feature

**Branch**: `001-blockchain-demo`
**Spec**: `specs/001-blockchain-demo/spec.md`
**Plan**: `specs/001-blockchain-demo/plan.md`

## Key Concepts

This demo implements:
- Block structure with index, timestamp, transactions, hashes, nonce
- SHA-256 cryptographic hashing via PHP's `hash()` function
- Proof of Work mining with configurable difficulty
- Transaction pool and block mining
- Chain validation and tamper detection

## Project Structure

```
app/
├── Models/           # Block, Transaction, Blockchain (plain PHP classes)
├── Services/         # HashService, MiningService, ValidationService
├── Http/Controllers/ # BlockchainController (web UI)
└── Console/Commands/ # Artisan CLI commands

resources/views/blockchain/  # Blade templates
tests/                       # PHPUnit tests
```

## Commands

```bash
php artisan blockchain:init --difficulty=2
php artisan blockchain:add-tx {sender} {recipient} {amount}
php artisan blockchain:mine
php artisan blockchain:validate
php artisan blockchain:show [--json]
```

## Important Notes

- Models are NOT Eloquent models - they are plain PHP classes
- Blockchain state persists via Laravel Cache between requests
- This is an educational demo, not production code
- No networking, distributed consensus, or real cryptographic wallets
