# Research: Blockchain Demo Implementation

**Feature**: 001-blockchain-demo
**Date**: 2026-01-18
**Status**: Complete

## Research Tasks

### 1. SHA-256 Hashing in PHP

**Decision**: Use PHP's built-in `hash()` function with 'sha256' algorithm

**Rationale**:
- Native PHP function, no external dependencies required
- Consistent behavior across all PHP installations
- Returns hexadecimal string by default, perfect for blockchain display
- Cryptographically secure and widely audited

**Alternatives Considered**:
- `hash_hmac()` - Not needed; HMAC is for message authentication, not block hashing
- `openssl_digest()` - Equivalent functionality but `hash()` is more commonly used
- External libraries (e.g., `phpseclib`) - Unnecessary overhead for SHA-256

**Usage Pattern**:
```php
$hash = hash('sha256', $data);  // Returns 64-character hex string
```

---

### 2. Block Data Serialization for Hashing

**Decision**: JSON encoding with sorted keys for deterministic serialization

**Rationale**:
- JSON is human-readable, aids educational understanding
- `JSON_FORCE_OBJECT` ensures consistent array handling
- Sorted keys (`JSON_SORT_KEYS` flag available in PHP 8.1+) ensures identical hashes regardless of property order
- Timestamps as Unix integers for consistency

**Alternatives Considered**:
- `serialize()` - PHP-specific, less readable, version-dependent
- Custom string concatenation - Error-prone, harder to debug
- MessagePack/Protobuf - Overkill for educational demo

**Usage Pattern**:
```php
$dataString = json_encode([
    'index' => $this->index,
    'timestamp' => $this->timestamp,
    'transactions' => $this->transactions,
    'previousHash' => $this->previousHash,
    'nonce' => $this->nonce,
], JSON_THROW_ON_ERROR);
```

---

### 3. Proof of Work Implementation

**Decision**: Simple iterative nonce increment checking hash prefix

**Rationale**:
- Educational clarity - easy to understand the mining concept
- Difficulty measured by leading zeros (e.g., difficulty 2 = "00" prefix)
- CPU-bound operation demonstrates the "work" in Proof of Work
- No need for parallel processing in demo context

**Alternatives Considered**:
- Multi-threaded mining - Complex, not educational, PHP not ideal for this
- Difficulty based on hash value comparison - Less intuitive than leading zeros
- Target-based difficulty (Bitcoin-style) - Overly complex for demo

**Usage Pattern**:
```php
$target = str_repeat('0', $difficulty);
while (substr($hash, 0, $difficulty) !== $target) {
    $nonce++;
    $hash = $this->calculateHash($nonce);
}
```

---

### 4. Blockchain State Management in Laravel

**Decision**: Singleton service bound in Laravel container with session/cache persistence

**Rationale**:
- Service container provides clean dependency injection
- Session storage allows per-user blockchain in web UI
- Cache allows CLI commands to share state
- In-memory option for pure unit testing

**Alternatives Considered**:
- Database persistence (Eloquent) - Adds complexity, not needed for demo
- File-based storage - Filesystem dependencies, permissions issues
- Static class property - Doesn't work across HTTP requests

**Implementation Approach**:
```php
// AppServiceProvider
$this->app->singleton(Blockchain::class, function ($app) {
    $chain = Cache::get('blockchain');
    return $chain ?? new Blockchain(difficulty: 2);
});
```

---

### 5. Artisan Command Design

**Decision**: Separate commands for each operation with consistent output format

**Rationale**:
- Clear single-responsibility per command
- Follows Laravel conventions
- Easy to test individually
- JSON output option for scripting

**Commands**:
| Command | Purpose | Example |
|---------|---------|---------|
| `blockchain:init` | Create new chain with genesis block | `php artisan blockchain:init --difficulty=2` |
| `blockchain:add-tx` | Add transaction to pending pool | `php artisan blockchain:add-tx Alice Bob 50` |
| `blockchain:mine` | Mine pending transactions into block | `php artisan blockchain:mine` |
| `blockchain:validate` | Check chain integrity | `php artisan blockchain:validate` |
| `blockchain:show` | Display chain state | `php artisan blockchain:show --json` |

---

### 6. Web UI Visualization

**Decision**: Simple Blade templates with Tailwind CSS, no JavaScript framework

**Rationale**:
- Blade is Laravel-native, no build step required
- Tailwind provides quick styling without custom CSS
- Server-rendered pages sufficient for demo
- Real-time updates not required for educational purposes

**Alternatives Considered**:
- Vue.js/React SPA - Overengineered for simple visualization
- Livewire - Adds complexity without clear benefit
- Bootstrap - Heavier than Tailwind, more opinionated

**UI Components**:
- Dashboard showing chain overview (block count, difficulty, validity status)
- Block list with expandable transaction details
- Forms for adding transactions and triggering mining
- Visual indicator when chain is invalid (tampering demo)

---

### 7. Testing Strategy

**Decision**: PHPUnit with unit tests for services and feature tests for commands/HTTP

**Rationale**:
- PHPUnit is Laravel's default testing framework
- Unit tests for pure domain logic (Block, Transaction, hashing)
- Feature tests for CLI commands and HTTP endpoints
- No mocking of hash functions (deterministic, fast)

**Test Categories**:
| Category | Focus | Example |
|----------|-------|---------|
| Unit | Block creation, hash calculation | `BlockTest::test_hash_changes_with_nonce()` |
| Unit | Transaction structure | `TransactionTest::test_transaction_serialization()` |
| Unit | Mining service | `MiningServiceTest::test_finds_valid_nonce()` |
| Feature | Chain validation | `BlockchainValidationTest::test_detects_tampering()` |
| Feature | CLI commands | `BlockchainCommandsTest::test_mine_command()` |

---

## Resolved Clarifications

All technical decisions have been made. No outstanding clarifications.

| Item | Resolution |
|------|------------|
| Language | PHP 8.2+ with Laravel 11.x |
| Hashing | Native `hash('sha256', ...)` |
| Serialization | JSON with consistent key ordering |
| State persistence | Laravel Cache (between requests) |
| UI approach | Blade + Tailwind, server-rendered |
| Testing | PHPUnit (unit + feature tests) |
