@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Tambah Paket Top-Up</h1>

    <form action="{{ route('topups.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-gray-700 mb-1">Game</label>
            <select name="game_id" class="w-full border border-gray-300 rounded px-3 py-2">
                @foreach ($games as $game)
                    <option value="{{ $game->id }}">{{ $game->name }}</option>
                @endforeach
            </select>
            @error('game_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Nama Paket</label>
            <input type="text" name="package_name" value="{{ old('package_name') }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('package_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            <i class="fa fa-plus"></i> Tambah
        </button>
    </form>
@endsection
