<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    @fonts

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    <header class="bg-green-950 py-0">
        <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center lg:justify-between">
            <div class="w-full max-w-100">
                <img src="{{ asset('img/logo.svg') }}" alt="CashTracker Logo" class="w-full block">
            </div>
            <nav class="flex flex-col lg:flex-row items-center gap-4">
                @auth
                    <p class="text-white font-bold uppercase p-2">Hola, {{ Auth::user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 transition-colors px-4 py-2 rounded-lg text-white font-bold text-sm uppercase cursor-pointer">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-white font-bold uppercase p-2">Iniciar Sesión</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="font-bold uppercase border-2 border-amber-500 px-5 py-2 text-amber-500">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>
    @yield('contents')
</body>

</html>
