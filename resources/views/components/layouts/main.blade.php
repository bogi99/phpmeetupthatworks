@props(['title' => config('app.name', 'Laravel')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col antialiased bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-5" aria-label="Main navigation">
            <a href="{{ route('welcome') }}" class="flex items-center gap-3 font-semibold text-slate-950">
                <span class="grid size-9 place-items-center rounded-lg bg-indigo-600 text-sm text-white">PM</span>
                <span>{{ config('app.name', 'PHP Meetup') }}</span>
            </a>

            <div class="flex items-center gap-5">
                <a href="{{ route('welcome') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">
                    Home
                </a>

                @guest
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        Register
                    </a>
                @endguest

                @auth
                    <a href="{{ route('profile') }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-600">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-slate-400 hover:text-slate-950">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6 text-sm text-slate-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'PHP Meetup') }}
        </div>
    </footer>
</body>
</html>