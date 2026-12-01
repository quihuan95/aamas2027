<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8" />
    <link rel="icon" href="data:," />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'AAMAS 2027')</title>
    
    <!-- Fonts and Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;700&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-white text-gray-900">
    <x-header />
    
    <main class="flex flex-col">
        @yield('content')
    </main>
    
    <x-footer />
    
    @stack('scripts')
</body>
</html>

