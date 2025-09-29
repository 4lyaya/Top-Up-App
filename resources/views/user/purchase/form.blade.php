@extends('layouts.user')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Top-Up: {{ $game->name }}</h1>

    <form action="{{ route('user.purchase.process', $game->id) }}" method="POST"
        class="bg-white rounded-lg shadow p-6 max-w-lg">
        @csrf

        <div class="mb-4">
            <label for="topup_id" class="block text-gray-700 font-semibold mb-2">Paket Top-Up</label>
            <select name="topup_id" id="topup_id" class="w-full border border-gray-300 rounded px-3 py-2">
                @foreach ($topups as $topup)
                    <option value="{{ $topup->id }}">
                        {{ $topup->package_name }} - Rp {{ number_format($topup->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
            @error('topup_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="payment_method_id" class="block text-gray-700 font-semibold mb-2">Metode Pembayaran</label>
            <select name="payment_method_id" id="payment_method_id" class="w-full border border-gray-300 rounded px-3 py-2">
                @foreach ($methods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
            @error('payment_method_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="game_user_id" class="block text-gray-700 font-semibold mb-2">ID Player / Username</label>
            <input type="text" name="game_user_id" id="game_user_id"
                class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="game_server_id" class="block text-gray-700 font-semibold mb-2">Server / Region</label>
            <input type="text" name="game_server_id" id="game_server_id"
                class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded w-full">
            Proses Top-Up
        </button>
    </form>
@endsection
