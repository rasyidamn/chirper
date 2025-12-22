<!DOCTYPE html>
<html lang="en" data-theme="emerald">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ isset($title) ? $title . ' - Chirper' : 'Chirper' }} </title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=abeezee:400" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css'], ['resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-200 font-sans">

    <nav class="navbar bg-base-100 sticky top-0 z-49 shadow-sm">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">🦅 Chirper</a>
        </div>
        <div class="navbar-end gap-2">
            @auth
            <span class="text-sm"> {{ auth()->user()->name }} </span>
            <form method="POST" action="/logout" class="inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-error btn-sm">
                    Logout
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Sign In</a>
            <a href="/register" class="btn btn-primary btn-sm">Sign Up</a>
            @endauth
        </div>

    </nav>

    @if (session('success'))
    <div class="toast toast-top toast-center z-50">
        <div class="alert alert-success animate-fade-out">
            <x-heroicon-s-check-badge class="size-6 text-slate-100" />
            <span class="font-semibold text-white">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <main class="flex-1 container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
        <div>
            <p>©️ 2025 Chirper - Built with laravel and 💕</p>
        </div>
    </footer>

</body>

</html>
