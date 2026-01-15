<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
    <div class="min-h-screen flex bg-gray-100">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r">
            <div class="h-16 flex items-center justify-center border-b">
                <span class="text-xl font-bold text-indigo-600">
                    StockTracker
                </span>
            </div>

            <nav class="mt-4 space-y-1 px-4">
                <a href="{{ route('dashboard') }}"
                   class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-100 hover:text-indigo-700">
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}"
                   class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-100 hover:text-indigo-700">
                    Products
                </a>

                <a href="{{ route('categories.index') }}"
                   class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-100 hover:text-indigo-700">
                    Categories
                </a>

                <a href="#"
                   class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-indigo-100 hover:text-indigo-700">
                    Settings
                </a>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

    </div>
</body>

</html>
