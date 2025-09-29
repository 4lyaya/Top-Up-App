@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Detail Transaksi</h1>

    <div class="mb-4">
        <p><strong>Kode Transaksi:</strong> {{ $transaction->transaction_code }}</p>
        <p><strong>User:</strong> {{ $transaction->user->name }} ({{ $transaction->user->email }})</p>
        <p><strong>Game:</strong> {{ $transaction->purchaseHistory->topup->game->name }}</p>
        <p><strong>Paket Topup:</strong> {{ $transaction->purchaseHistory->topup->package_name }}</p>
        <p><strong>Metode Pembayaran:</strong> {{ $transaction->paymentMethod->name }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($transaction->status) }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y H:i') }}</p>
    </div>

    <a href="{{ route('admin.transactions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
@endsection
