<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>{{ config('app.name', 'Acceuil') }}</title>
    <!-- Tailwind CSS CDN -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
</head>

<body class="bg-gray-100 min-h-screen">
    {{-- <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800">
                {{ config('app.name', 'Laravel') }}
            </a>
            <!-- Add navigation links here -->
        </div>
    </nav> --}}
    <main class="container mx-auto flex items-center justify-center min-h-screen">
        @yield('content')
    </main>

</body>

</html>
