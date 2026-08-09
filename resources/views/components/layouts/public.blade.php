@php
    $siteName = \App\Models\SiteSetting::get('site_title') ?: config('app.name');
    $pageTitle = $title ?? \App\Models\SiteSetting::get('default_meta_title') ?? $siteName;
    $pageDescription = $description ?? \App\Models\SiteSetting::get('default_meta_description') ?? '';
    $canonicalUrl = $canonical ?? url()->current();
    $ogType = $type ?? 'website';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">

    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @isset($image)
        <meta property="og:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="twitter:card" content="summary">
    @endisset
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="flex h-full flex-col bg-white text-neutral-900">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-neutral-900 focus:px-4 focus:py-2 focus:text-white"
    >
        Skip to main content
    </a>

    <header class="sticky top-0 z-50">
        <x-navigation />
    </header>

    <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-6 py-12 sm:py-16 lg:px-8">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
