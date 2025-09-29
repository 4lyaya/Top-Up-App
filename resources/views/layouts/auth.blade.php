<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth - {{ $title ?? 'Login' }}</title>
    <script src="https://cdn.tailwindcss.com/3.3.2"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h1 class="text-2xl font-bold text-center mb-6">{{ $title ?? 'Authentication' }}</h1>
        @yield('content')
    </div>
</body>

</html>
