<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Error' }} &middot; {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="flex h-full flex-col items-center justify-center bg-white px-6 text-neutral-900">
    <div class="max-w-md text-center">
        <p class="text-sm font-medium text-neutral-500">{{ $code ?? '' }}</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-neutral-900">
            {{ $title ?? 'Something went wrong' }}
        </h1>
        <p class="mt-3 text-neutral-600">
            {{ $slot }}
        </p>
        <a href="{{ url('/') }}" class="mt-6 inline-block text-sm font-medium text-neutral-900 underline">
            Return home
        </a>
    </div>
</body>
</html>
