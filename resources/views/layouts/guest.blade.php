<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="/logo.png">

        <title>{{ config('app.name', 'Sleep Tracker') }}</title>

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
                            }
                        }
                    }
                }
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-white antialiased bg-black min-h-screen" style="background-image: url('/bg-glass.png'); background-size: cover; background-attachment: fixed; background-position: center;">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative bg-black/40 backdrop-blur-sm">
            
            <div class="z-10 mb-8">
                <a href="/" class="flex flex-col items-center gap-4 text-4xl font-bold tracking-tight">
                    <img src="/logo.png" alt="Logo" class="w-20 h-20 rounded-2xl glass border border-white/20 shadow-2xl">
                    <span class="text-glow">Poduko Ra</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-10 py-12 glass border border-white/10 shadow-2xl rounded-3xl overflow-hidden z-10">
                {{ $slot }}
            </div>
            
            <div class="mt-12 text-white/50 font-medium uppercase text-xs z-10 tracking-widest">
                &copy; {{ date('Y') }} PODUKO RA. ELITE REST INSIGHTS.
            </div>
        </div>
    </body>
</html>
