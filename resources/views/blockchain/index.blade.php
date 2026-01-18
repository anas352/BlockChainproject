<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blockchain Demo</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Blockchain Demo</h1>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-3 mb-4 rounded">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="bg-yellow-200 text-yellow-800 p-3 mb-4 rounded">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
            <div class="bg-blue-200 text-blue-800 p-3 mb-4 rounded">{{ session('info') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-200 text-red-800 p-3 mb-4 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="col-span-1">
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="text-xl font-bold mb-2">Controls</h2>
                    <div class="flex flex-col space-y-2">
                        <form action="{{ route('blockchain.init') }}" method="POST" class="flex items-center space-x-2">
                            @csrf
                            <input type="number" name="difficulty" value="{{ $blockchain->difficulty }}" class="border p-2 rounded w-20">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Init/Set Difficulty</button>
                        </form>
                        <form action="{{ route('blockchain.mine') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded w-full">Mine Block</button>
                        </form>
                        <form action="{{ route('blockchain.validate') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded w-full">Validate Chain</button>
                        </form>
                        <form action="{{ route('blockchain.reset') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded w-full">Reset Chain</button>
                        </form>
                    </div>
                </div>

                <div class="bg-white p-4 rounded shadow mt-4">
                    <h2 class="text-xl font-bold mb-2">Add Transaction</h2>
                    <form action="{{ route('blockchain.transaction') }}" method="POST" class="flex flex-col space-y-2">
                        @csrf
                        <input type="text" name="sender" placeholder="Sender" class="border p-2 rounded" value="{{ old('sender') }}">
                        <input type="text" name="recipient" placeholder="Recipient" class="border p-2 rounded" value="{{ old('recipient') }}">
                        <input type="number" step="0.01" name="amount" placeholder="Amount" class="border p-2 rounded" value="{{ old('amount') }}">
                        <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded">Add Transaction</button>
                    </form>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="text-xl font-bold mb-2">Blockchain State</h2>
                    <p><strong>Difficulty:</strong> {{ $blockchain->difficulty }}</p>
                    <p><strong>Blocks:</strong> {{ $blockchain->getChain()->count() }}</p>
                    <p><strong>Pending Transactions:</strong> {{ $blockchain->getPendingTransactions()->count() }}</p>
                    <p><strong>Is Valid:</strong> @if($blockchain->isValid()) <span class="text-green-500">Yes</span> @else <span class="text-red-500">No</span> @endif</p>
                </div>

                <div class="mt-4">
                    @foreach($blockchain->getChain()->reverse() as $block)
                        @include('blockchain.partials.block', ['block' => $block])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>
</html>
