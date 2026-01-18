<?php

use App\Http\Controllers\BlockchainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlockchainController::class, 'index']);
Route::post('/blockchain/init', [BlockchainController::class, 'init'])->name('blockchain.init');
Route::post('/blockchain/transaction', [BlockchainController::class, 'addTransaction'])->name('blockchain.transaction');
Route::post('/blockchain/mine', [BlockchainController::class, 'mine'])->name('blockchain.mine');
Route::post('/blockchain/validate', [BlockchainController::class, 'validate'])->name('blockchain.validate');
Route::post('/blockchain/tamper/{index}', [BlockchainController::class, 'tamper'])->name('blockchain.tamper');
Route::post('/blockchain/reset', [BlockchainController::class, 'reset'])->name('blockchain.reset');
