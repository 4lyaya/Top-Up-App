@extends('layouts.user')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <i class="fa fa-user text-4xl mb-2 text-blue-500"></i>
            <span class="text-gray-600">Profil Anda</span>
            <a href="{{ route('user.profile.show') }}"
                class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Lihat Profil
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <i class="fa fa-shopping-cart text-4xl mb-2 text-green-500"></i>
            <span class="text-gray-600">Riwayat Pembelian</span>
            <a href="{{ route('user.history') }}" class="mt-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                Lihat History
            </a>
        </div>
    </div>
@endsection
