<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="/logo.png">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind Play CDN config matching glassmorphism -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            glass: {
                                DEFAULT: 'rgba(255, 255, 255, 0.1)',
                                border: 'rgba(255, 255, 255, 0.2)',
                                dark: 'rgba(0, 0, 0, 0.4)',
                            },
                            accent: {
                                blue: '#3B82F6',
                                purple: '#8B5CF6',
                            }
                        },
                    }
                }
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-white selection:bg-accent-purple/30 bg-black" style="background-image: url('/bg-glass.png'); background-size: cover; background-attachment: fixed; background-position: center;">
        <div class="min-h-screen bg-black/40 backdrop-blur-sm">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass border-b border-white/10 mt-4 mx-4 rounded-2xl overflow-hidden">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <h1 class="text-3xl font-bold tracking-tight text-glow">{{ $header }}</h1>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="p-6 max-w-7xl mx-auto">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
