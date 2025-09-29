@extends('layouts.user')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Profil Saya</h1>

    <form action="{{ route('user.profile.update') }}" method="POST" class="bg-white rounded-lg shadow p-6 max-w-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                class="w-full border border-gray-300 rounded px-3 py-2">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" name="email" id="email" value="{{ $user->email }}" disabled
                class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 cursor-not-allowed">
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Update Profil
        </button>
    </form>
@endsection
