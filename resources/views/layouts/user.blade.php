<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - {{ $title ?? 'Dashboard' }}</title>
    <script src="https://cdn.tailwindcss.com/3.3.2"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4 flex justify-between">
        <a href="{{ route('dashboard') }}" class="font-bold text-xl">My Account</a>
        <div class="space-x-4">
            <a href="{{ route('user.profile.show') }}" class="hover:underline">
                <i class="fa fa-user"></i> Profile
            </a>
            <a href="{{ route('user.history') }}" class="hover:underline">
                <i class="fa fa-history"></i> History
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-500">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="container mx-auto p-6">
        @yield('content')
    </main>

    <footer class="bg-white shadow mt-6 p-4 text-center text-sm text-gray-600">
        &copy; {{ date('Y') }} TopUp Games - User Dashboard
    </footer>
</body>

</html>
