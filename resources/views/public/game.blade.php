@extends('layouts.public')

@section('content')
    <a href="{{ route('public.index') }}" class="text-blue-500 hover:underline mb-4 inline-block">
        <i class="fa fa-arrow-left"></i> Kembali ke daftar game
    </a>

    <h1 class="text-3xl font-bold mb-4">{{ $game->name }}</h1>

    @if ($topups->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($topups as $topup)
                <div class="bg-white rounded-lg shadow p-4 flex flex-col">
                    <h2 class="text-xl font-semibold mb-2">{{ $topup->package_name }}</h2>
                    <p class="text-gray-700 mb-2">Harga: <span class="font-bold">Rp
                            {{ number_format($topup->price, 0, ',', '.') }}</span></p>
                    @if ($topup->game_options)
                        <p class="text-gray-600 mb-2">Detail:</p>
                        <ul class="list-disc list-inside text-gray-600 mb-4">
                            @foreach ($topup->game_options as $key => $value)
                                <li>{{ $key }}: {{ $value }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <a href="{{ route('public.buy', $topup->id) }}"
                        class="mt-auto bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-center">
                        <i class="fa fa-shopping-cart"></i> Beli
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Belum ada paket top-up untuk game ini.</p>
    @endif
@endsection
