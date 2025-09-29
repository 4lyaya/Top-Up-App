@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Daftar Transaksi</h1>

    <div class="mb-4 flex justify-between items-center">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex gap-2">
            <select name="status" class="border border-gray-300 rounded px-3 py-2">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Filter
            </button>
        </form>
    </div>

    <table class="w-full table-auto border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Kode Transaksi</th>
                <th class="border px-4 py-2">User</th>
                <th class="border px-4 py-2">Game</th>
                <th class="border px-4 py-2">Topup</th>
                <th class="border px-4 py-2">Metode Pembayaran</th>
                <th class="border px-4 py-2">Jumlah</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr class="text-center">
                    <td class="border px-4 py-2">{{ $transaction->transaction_code }}</td>
                    <td class="border px-4 py-2">{{ $transaction->user->name }}</td>
                    <td class="border px-4 py-2">{{ $transaction->purchaseHistory->topup->game->name }}</td>
                    <td class="border px-4 py-2">{{ $transaction->purchaseHistory->topup->package_name }}</td>
                    <td class="border px-4 py-2">{{ $transaction->paymentMethod->name }}</td>
                    <td class="border px-4 py-2">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    <td class="border px-4 py-2">
                        <span
                            class="px-2 py-1 rounded 
                    {{ $transaction->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                    {{ $transaction->status == 'completed' ? 'bg-green-200 text-green-800' : '' }}
                    {{ $transaction->status == 'failed' ? 'bg-red-200 text-red-800' : '' }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td class="border px-4 py-2 flex justify-center gap-2">
                        @if ($transaction->status == 'pending')
                            <form action="{{ route('admin.transactions.updateStatus', $transaction->id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded">
                                    <i class="fa fa-check"></i> Selesai
                                </button>
                            </form>
                            <form action="{{ route('admin.transactions.updateStatus', $transaction->id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="failed">
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded">
                                    <i class="fa fa-times"></i> Gagal
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.transactions.show', $transaction->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded">
                            <i class="fa fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="border px-4 py-2 text-center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
