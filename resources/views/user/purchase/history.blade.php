@extends('layouts.user')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Riwayat Pembelian</h1>

    @if ($histories->count() > 0)
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">Game</th>
                    <th class="px-4 py-2">Paket</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Kode Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($histories as $history)
                    <tr class="border-b text-center">
                        <td class="px-4 py-2">{{ $history->topup->game->name }}</td>
                        <td class="px-4 py-2">{{ $history->topup->package_name }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($history->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ ucfirst($history->status) }}</td>
                        <td class="px-4 py-2">{{ $history->transaction->transaction_code ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-600">Belum ada riwayat pembelian.</p>
    @endif
@endsection
