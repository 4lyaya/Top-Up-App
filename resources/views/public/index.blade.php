@extends('layouts.public')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Daftar Game</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($games as $game)
            <div class="bg-white rounded-lg shadow p-4 flex flex-col">
                <h2 class="text-xl font-semibold mb-2">{{ $game->name }}</h2>
                <p class="text-gray-600 mb-4">Slug: {{ $game->slug }}</p>
                <a href="{{ route('public.game', $game->slug) }}"
                    class="mt-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center">
                    <i class="fa fa-eye"></i> Lihat Paket
                </a>
            </div>
        @endforeach
    </div>
@endsection
