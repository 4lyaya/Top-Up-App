<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ $title ?? 'Dashboard' }}</title>
    <script src="https://cdn.tailwindcss.com/3.3.2"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 text-gray-900 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg h-screen p-4 fixed">
        <h1 class="text-xl font-bold mb-6">Admin Panel</h1>
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                <i class="fa fa-home"></i> Dashboard
            </a>
            <a href="{{ route('games.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                <i class="fa fa-gamepad"></i> Games
            </a>
            <a href="{{ route('topups.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                <i class="fa fa-coins"></i> Topups
            </a>
            <a href="{{ route('payment-methods.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                <i class="fa fa-credit-card"></i> Payment Methods
            </a>
            <a href="{{ route('transactions.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                <i class="fa fa-receipt"></i> Transactions
            </a>
        </nav>
    </aside>

    <!-- Content -->
    <div class="flex-1 ml-64 min-h-screen">
        <header class="bg-white shadow p-4 flex justify-between">
            <h2 class="font-semibold text-lg">{{ $title ?? 'Dashboard' }}</h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-500"><i class="fa fa-sign-out-alt"></i> Logout</button>
            </form>
        </header>

        <main class="p-6">
            @yield('content')
        </main>
    </div>
</body>

</html>
