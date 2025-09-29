@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <i class="fa fa-users text-4xl mb-2 text-blue-500"></i>
            <span class="text-gray-600">Total Users</span>
            <span class="font-bold text-xl">{{ $totalUsers }}</span>
        </div>

        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <i class="fa fa-shopping-cart text-4xl mb-2 text-green-500"></i>
            <span class="text-gray-600">Total Transaksi</span>
            <span class="font-bold text-xl">{{ $totalTransactions }}</span>
        </div>

        <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <i class="fa fa-gamepad text-4xl mb-2 text-purple-500"></i>
            <span class="text-gray-600">Total Game</span>
            <span class="font-bold text-xl">{{ $games }}</span>
        </div>
    </div>
@endsection
