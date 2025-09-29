@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Daftar Game</h1>

    <a href="{{ route('games.create') }}"
        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        <i class="fa fa-plus"></i> Tambah Game
    </a>

    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-2">Nama Game</th>
                <th class="px-4 py-2">Slug</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($games as $game)
                <tr class="border-b text-center">
                    <td class="px-4 py-2">{{ $game->name }}</td>
                    <td class="px-4 py-2">{{ $game->slug }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('games.edit', $game->id) }}"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Hapus game ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
