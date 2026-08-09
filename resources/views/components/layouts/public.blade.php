<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $description ?? '' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-full flex-col bg-white text-neutral-900">
    <header class="border-b border-neutral-200">
        <div class="mx-auto max-w-5xl px-6 py-4">
            <a href="{{ url('/') }}" class="text-lg font-medium tracking-tight">
                {{ config('app.name') }}
            </a>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-6 py-12">
        {{ $slot }}
    </main>

    <footer class="border-t border-neutral-200">
        <div class="mx-auto max-w-5xl px-6 py-6 text-sm text-neutral-500">
            &copy; {{ now()->year }} {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>
