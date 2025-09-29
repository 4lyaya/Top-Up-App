<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TopUp Games' }}</title>
    <script src="https://cdn.tailwindcss.com/3.3.2"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 text-gray-900">
    <nav class="bg-white shadow p-4 flex justify-between">
        <a href="{{ route('public.index') }}" class="font-bold text-xl">TopUp Games</a>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="px-3">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 text-red-500">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-3">Login</a>
                <a href="{{ route('register') }}" class="px-3">Register</a>
            @endauth
        </div>
    </nav>

    <main class="container mx-auto p-6">
        @yield('content')
    </main>

    <footer class="bg-white shadow mt-6 p-4 text-center text-sm text-gray-600">
        &copy; {{ date('Y') }} TopUp Games. All rights reserved.
    </footer>
</body>

</html>
