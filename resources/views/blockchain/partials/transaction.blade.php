<div class="text-sm py-1">
    <span><strong>From:</strong> {{ $transaction->sender }}</span> |
    <span><strong>To:</strong> {{ $transaction->recipient }}</span> |
    <span><strong>Amount:</strong> <span class="font-bold text-green-600">{{ $transaction->amount }}</span></span>
</div>
