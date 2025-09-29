@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Game</h1>

    <form action="{{ route('games.update', $game->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-gray-700 mb-1">Nama Game</label>
            <input type="text" name="name" value="{{ old('name', $game->name) }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $game->slug) }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('slug')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded">
            <i class="fa fa-edit"></i> Update
        </button>
    </form>
@endsection
