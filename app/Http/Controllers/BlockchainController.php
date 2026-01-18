<?php

namespace App\Http\Controllers;

use App\Models\Blockchain;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class BlockchainController extends Controller
{
    public function index(Blockchain $blockchain)
    {
        return view('blockchain.index', [
            'blockchain' => $blockchain,
        ]);
    }

    public function init(Request $request, Blockchain $blockchain)
    {
        $difficulty = $request->input('difficulty', 2);
        $blockchain->setDifficulty((int)$difficulty);
        Cache::put('blockchain', $blockchain);

        return redirect('/')->with('success', "Blockchain initialized with difficulty {$difficulty}");
    }

    public function addTransaction(Request $request, Blockchain $blockchain)
    {
        $validator = Validator::make($request->all(), [
            'sender' => 'required|string|max:100',
            'recipient' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return redirect('/')->withErrors($validator)->withInput();
        }

        $blockchain->addTransaction(
            $request->input('sender'),
            $request->input('recipient'),
            (float)$request->input('amount')
        );
        Cache::put('blockchain', $blockchain);

        return redirect('/')->with('success', 'Transaction added successfully.');
    }

    public function mine(Blockchain $blockchain)
    {
        $minedBlock = $blockchain->mineBlock();
        Cache::put('blockchain', $blockchain);

        if ($minedBlock) {
            return redirect('/')->with('success', "Block #{$minedBlock->index} mined successfully!");
        }

        return redirect('/')->with('info', 'No pending transactions to mine.');
    }

    public function validate(Blockchain $blockchain)
    {
        if ($blockchain->isValid()) {
            return redirect('/')->with('success', 'Blockchain is valid.');
        }

        return redirect('/')->with('error', 'Blockchain is invalid!');
    }

    public function tamper(Request $request, Blockchain $blockchain, int $index)
    {
        $blockchain->tamperBlock($index, [
            'sender' => 'Hacker',
            'recipient' => 'Hacked',
            'amount' => 1000000
        ]);
        Cache::put('blockchain', $blockchain);

        return redirect('/')->with('warning', "Block #{$index} has been tampered with for demonstration.");
    }

    public function reset()
    {
        Cache::forget('blockchain');
        return redirect('/')->with('success', 'Blockchain has been reset.');
    }
}
