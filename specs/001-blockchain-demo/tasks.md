# Tasks: Blockchain Demo

**Input**: Design documents from `/specs/001-blockchain-demo/`
**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/

**Tests**: Tests are included per the plan.md specification (PHPUnit unit and feature tests).

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Project type**: Laravel web application with CLI
- **Source**: `app/` (Models, Services, Controllers, Commands)
- **Views**: `resources/views/`
- **Tests**: `tests/Unit/`, `tests/Feature/`
- **Routes**: `routes/web.php`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Laravel project initialization and basic structure

- [x] T001 Create Laravel 11.x project with `composer create-project laravel/laravel blockchain-demo`
- [x] T002 Install and configure Tailwind CSS via `npm install -D tailwindcss postcss autoprefixer`
- [x] T003 [P] Configure tailwind.config.js with Blade template paths
- [x] T004 [P] Update resources/css/app.css with Tailwind directives
- [x] T005 Run `npm run build` to compile assets
- [x] T006 Create directory structure: app/Models/, app/Services/, app/Console/Commands/

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core blockchain infrastructure that MUST be complete before ANY user story can be implemented

**CRITICAL**: No user story work can begin until this phase is complete

- [x] T007 Create Transaction model in app/Models/Transaction.php (readonly properties: sender, recipient, amount, timestamp; toArray method)
- [x] T008 Create Block model in app/Models/Block.php (properties: index, timestamp, transactions, previousHash, nonce, hash; calculateHash and toArray methods)
- [x] T009 Create HashService in app/Services/HashService.php (SHA-256 hashing using PHP hash() function with JSON serialization)
- [x] T010 Create Blockchain model in app/Models/Blockchain.php (properties: chain, pendingTransactions, difficulty; constructor creates genesis block)
- [x] T011 Register Blockchain as singleton in app/Providers/AppServiceProvider.php with Cache persistence
- [x] T012 [P] Create BlockTest unit test in tests/Unit/BlockTest.php (test hash calculation, nonce changes hash)
- [x] T013 [P] Create TransactionTest unit test in tests/Unit/TransactionTest.php (test creation, serialization)
- [x] T014 [P] Create HashServiceTest unit test in tests/Unit/HashServiceTest.php (test SHA-256 output format)

**Checkpoint**: Foundation ready - Block, Transaction, Blockchain models exist with hashing capability

---

## Phase 3: User Story 1 - Create and Mine a Block (Priority: P1) MVP

**Goal**: Implement Proof of Work mining so users can create blocks with valid hashes meeting difficulty targets

**Independent Test**: Create a block with sample data, run mining, verify hash has required leading zeros

### Tests for User Story 1

- [x] T015 [P] [US1] Create MiningServiceTest in tests/Unit/MiningServiceTest.php (test finds valid nonce, hash meets difficulty)

### Implementation for User Story 1

- [x] T016 [US1] Implement MiningService in app/Services/MiningService.php (mine method: increment nonce until hash meets difficulty)
- [x] T017 [US1] Add mineBlock method to Blockchain model in app/Models/Blockchain.php (use MiningService, return mined block)
- [x] T018 [US1] Create BlockchainMine command in app/Console/Commands/BlockchainMine.php (artisan blockchain:mine)
- [x] T019 [US1] Create BlockchainInit command in app/Console/Commands/BlockchainInit.php (artisan blockchain:init --difficulty)
- [x] T020 [US1] Create BlockchainShow command in app/Console/Commands/BlockchainShow.php (artisan blockchain:show --json)

**Checkpoint**: Can initialize blockchain and mine blocks via CLI with Proof of Work

---

## Phase 4: User Story 2 - Build a Chain of Blocks (Priority: P1)

**Goal**: Link multiple blocks together so each block references the previous block's hash

**Independent Test**: Create genesis block, add blocks, verify previousHash chain links correctly

### Implementation for User Story 2

- [x] T021 [US2] Enhance Blockchain.mineBlock to set previousHash from getLatestBlock in app/Models/Blockchain.php
- [x] T022 [US2] Add getLatestBlock method to Blockchain in app/Models/Blockchain.php
- [x] T023 [US2] Add getChain method to Blockchain in app/Models/Blockchain.php
- [x] T024 [US2] Update BlockchainShow command to display chain with hash links in app/Console/Commands/BlockchainShow.php
- [x] T025 [P] [US2] Create BlockchainChainTest feature test in tests/Feature/BlockchainChainTest.php (test genesis auto-creation, hash linking)

**Checkpoint**: Multiple blocks can be mined with correct previousHash chain linking

---

## Phase 5: User Story 3 - Add Transactions to Blocks (Priority: P2)

**Goal**: Add transactions to a pending pool and include them when mining blocks

**Independent Test**: Create transactions, add to pool, mine block, verify transactions in mined block

### Implementation for User Story 3

- [x] T026 [US3] Add addTransaction method to Blockchain in app/Models/Blockchain.php (creates Transaction, adds to pendingTransactions)
- [x] T027 [US3] Add getPendingTransactions method to Blockchain in app/Models/Blockchain.php
- [x] T028 [US3] Update mineBlock to include pending transactions and clear pool in app/Models/Blockchain.php
- [x] T029 [US3] Create BlockchainAddTx command in app/Console/Commands/BlockchainAddTx.php (artisan blockchain:add-tx {sender} {recipient} {amount})
- [x] T030 [US3] Update BlockchainShow to display transactions per block in app/Console/Commands/BlockchainShow.php
- [x] T031 [P] [US3] Create TransactionFlowTest feature test in tests/Feature/TransactionFlowTest.php (test add tx, mine includes tx, pool cleared)

**Checkpoint**: Transactions can be added and mined into blocks via CLI

---

## Phase 6: User Story 4 - Validate Blockchain Integrity (Priority: P2)

**Goal**: Validate chain integrity and detect tampering by verifying hashes and chain links

**Independent Test**: Validate valid chain (passes), tamper with block data, re-validate (fails)

### Tests for User Story 4

- [x] T032 [P] [US4] Create BlockchainValidationTest in tests/Feature/BlockchainValidationTest.php (test valid chain passes, tampering detected, chain break detected)

### Implementation for User Story 4

- [x] T033 [US4] Create ValidationService in app/Services/ValidationService.php (validateChain method: check each block hash, check previousHash links)
- [x] T034 [US4] Add isValid method to Blockchain in app/Models/Blockchain.php (use ValidationService)
- [x] T035 [US4] Create BlockchainValidate command in app/Console/Commands/BlockchainValidate.php (artisan blockchain:validate)
- [x] T036 [US4] Add tamperBlock method to Blockchain for demo purposes in app/Models/Blockchain.php (modify block data without recalculating hash)

**Checkpoint**: Chain validation works and detects tampering via CLI

---

## Phase 7: User Story 5 - Demonstrate Proof of Work Difficulty (Priority: P3)

**Goal**: Allow configurable difficulty to demonstrate how it affects mining time

**Independent Test**: Mine at difficulty 1 (fast), mine at difficulty 3 (slower), observe time difference

### Implementation for User Story 5

- [x] T037 [US5] Add setDifficulty method to Blockchain in app/Models/Blockchain.php
- [x] T038 [US5] Update BlockchainInit command to accept --difficulty option in app/Console/Commands/BlockchainInit.php
- [x] T039 [US5] Update BlockchainMine to display iteration count and timing in app/Console/Commands/BlockchainMine.php
- [x] T040 [US5] Update BlockchainShow to display current difficulty setting in app/Console/Commands/BlockchainShow.php
- [x] T041 [P] [US5] Create DifficultyTest feature test in tests/Feature/DifficultyTest.php (test difficulty affects hash prefix requirement)

**Checkpoint**: Difficulty can be configured and mining time varies accordingly

---

## Phase 8: Web UI (Cross-Cutting)

**Goal**: Provide web interface for all blockchain operations

### Implementation

- [x] T042 Create BlockchainController in app/Http/Controllers/BlockchainController.php (index, init, addTransaction, mine, validate, tamper, reset methods)
- [x] T043 Define web routes in routes/web.php (GET /, POST /blockchain/init, /transaction, /mine, /validate, /tamper/{index}, /reset)
- [x] T044 Create main dashboard view in resources/views/blockchain/index.blade.php (chain status, block list, forms)
- [x] T045 [P] Create block partial in resources/views/blockchain/partials/block.blade.php (block display component)
- [x] T046 [P] Create transaction partial in resources/views/blockchain/partials/transaction.blade.php (transaction display)
- [x] T047 Add form validation and flash messages to BlockchainController in app/Http/Controllers/BlockchainController.php
- [x] T048 Style dashboard with Tailwind CSS classes in resources/views/blockchain/index.blade.php
- [x] T049 [P] Create WebUITest feature test in tests/Feature/WebUITest.php (test dashboard loads, forms submit correctly)

**Checkpoint**: Web UI fully functional for all blockchain operations

---

## Phase 9: Polish & Cross-Cutting Concerns

**Purpose**: Final improvements affecting multiple user stories

- [x] T050 [P] Add inline code comments explaining blockchain concepts in app/Models/Block.php
- [x] T051 [P] Add inline code comments explaining blockchain concepts in app/Models/Blockchain.php
- [x] T052 [P] Add inline code comments explaining blockchain concepts in app/Services/MiningService.php
- [x] T053 Run all tests with `php artisan test` and fix any failures
- [x] T054 Validate quickstart.md instructions by following setup steps
- [x] T055 Add error handling for edge cases (empty transactions, invalid difficulty, etc.)

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies - can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion - BLOCKS all user stories
- **User Stories (Phase 3-7)**: All depend on Foundational phase completion
  - US1 and US2 are both P1, can be done in sequence or parallel
  - US3 and US4 are both P2, can be done after P1 stories
  - US5 is P3, lowest priority
- **Web UI (Phase 8)**: Can start after Foundational, but benefits from all user stories being complete
- **Polish (Phase 9)**: Depends on all desired functionality being complete

### User Story Dependencies

- **User Story 1 (P1)**: Depends on Foundational - Core mining capability
- **User Story 2 (P1)**: Depends on Foundational - Can run parallel with US1, or after
- **User Story 3 (P2)**: Depends on US1 (needs mining) - Adds transactions
- **User Story 4 (P2)**: Depends on US2 (needs chain) - Adds validation
- **User Story 5 (P3)**: Depends on US1 (needs mining) - Difficulty configuration

### Within Each User Story

- Tests written first (when included)
- Models/Services before Commands
- Commands before integration
- Story complete before moving to next priority

### Parallel Opportunities

- T003, T004 can run in parallel (different files)
- T012, T013, T014 can run in parallel (different test files)
- T015 can start while T007-T011 are being implemented
- T045, T046 can run in parallel (different view files)
- T050, T051, T052 can run in parallel (different files for comments)

---

## Parallel Example: Foundational Phase

```bash
# After T007-T011 complete, launch tests in parallel:
Task: "Create BlockTest unit test in tests/Unit/BlockTest.php"
Task: "Create TransactionTest unit test in tests/Unit/TransactionTest.php"
Task: "Create HashServiceTest unit test in tests/Unit/HashServiceTest.php"
```

## Parallel Example: Web UI Phase

```bash
# After T044 (main view), launch partials in parallel:
Task: "Create block partial in resources/views/blockchain/partials/block.blade.php"
Task: "Create transaction partial in resources/views/blockchain/partials/transaction.blade.php"
```

---

## Implementation Strategy

### MVP First (User Stories 1 + 2 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL - blocks all stories)
3. Complete Phase 3: User Story 1 (Create and Mine)
4. Complete Phase 4: User Story 2 (Build Chain)
5. **STOP and VALIDATE**: Test via CLI - can mine blocks with chain links
6. Deploy/demo if ready - core blockchain concept demonstrated

### Incremental Delivery

1. Setup + Foundational → Foundation ready
2. Add User Story 1 → Can mine blocks (MVP core!)
3. Add User Story 2 → Blocks are linked (MVP complete!)
4. Add User Story 3 → Transactions work
5. Add User Story 4 → Validation detects tampering
6. Add User Story 5 → Difficulty demonstration
7. Add Web UI → Visual interface
8. Polish → Production ready

### CLI-First Strategy

All blockchain functionality works via CLI commands before web UI:
1. `php artisan blockchain:init --difficulty=2`
2. `php artisan blockchain:add-tx Alice Bob 50`
3. `php artisan blockchain:mine`
4. `php artisan blockchain:validate`
5. `php artisan blockchain:show`

Web UI wraps these same operations for visual demonstration.

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable via CLI
- Verify tests fail before implementing (TDD where tests included)
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Models are plain PHP classes (NOT Eloquent) - no database migrations needed
- Blockchain state persisted via Laravel Cache between requests
