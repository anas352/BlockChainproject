<div class="bg-white p-4 rounded shadow mb-4 break-words">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-bold">Block #{{ $block->index }} @if($block->index === 0) (Genesis) @endif</h3>
        <form action="{{ route('blockchain.tamper', $block->index) }}" method="POST">
            @csrf
            <button type="submit" class="bg-gray-400 text-white px-2 py-1 rounded text-xs">Tamper</button>
        </form>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
        <div><strong>Hash:</strong><br><span class="text-gray-600">{{ $block->hash }}</span></div>
        <div><strong>Previous Hash:</strong><br><span class="text-gray-600">{{ $block->previousHash }}</span></div>
        <div><strong>Timestamp:</strong><br><span class="text-gray-600">{{ date('Y-m-d H:i:s', $block->timestamp) }}</span></div>
        <div><strong>Nonce:</strong><br><span class="text-gray-600">{{ $block->nonce }}</span></div>
    </div>
    <div class="mt-2">
        <h4 class="font-bold">Transactions ({{ count($block->transactions) }})</h4>
        @if(count($block->transactions) > 0)
            <div class="border-t mt-1 pt-1">
                @foreach($block->transactions as $transaction)
                    @include('blockchain.partials.transaction', ['transaction' => $transaction])
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500">No transactions in this block.</p>
        @endif
    </div>
</div>
