@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Metode Pembayaran</h1>

    <form action="{{ route('payment-methods.update', $paymentMethod->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-gray-700 mb-1">Nama Metode</label>
            <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Tipe</label>
            <input type="text" name="type" value="{{ old('type', $paymentMethod->type) }}" required
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded">
            <i class="fa fa-edit"></i> Update
        </button>
    </form>
@endsection
