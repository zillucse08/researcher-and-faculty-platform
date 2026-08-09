@php
    $siteName = \App\Models\SiteSetting::get('site_title') ?: config('app.name');
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Research', 'route' => 'research.index', 'active' => 'research.*'],
        ['label' => 'Publications', 'route' => 'publications.index', 'active' => 'publications.*'],
        ['label' => 'Teaching', 'route' => 'teaching.index', 'active' => 'teaching.*'],
        ['label' => 'Activities', 'route' => 'activities.index', 'active' => 'activities.*'],
        ['label' => 'News', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'CV', 'route' => 'cv.show', 'active' => 'cv.*'],
    ];
@endphp

<nav x-data="{ open: false }" aria-label="Primary" class="border-b border-neutral-200">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $siteName }}" class="h-8 w-auto">
        </a>

        <ul class="hidden gap-6 sm:flex">
            @foreach ($navItems as $item)
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                        class="border-b-2 border-transparent pb-1 text-sm font-medium text-neutral-600 hover:text-neutral-900 aria-[current=page]:border-accent aria-[current=page]:text-accent"
                    >
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-3">
            <a
                href="{{ route('contact') }}"
                class="hidden items-center gap-1.5 rounded-full bg-accent px-5 py-2 text-sm font-medium text-white hover:bg-accent-hover sm:inline-flex"
            >
                Contact
                <x-heroicon-s-paper-airplane class="h-4 w-4 -rotate-45" />
            </a>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-navigation"
                class="rounded p-2 text-neutral-700 sm:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                <span class="sr-only">Toggle navigation menu</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="open" x-cloak class="border-t border-neutral-200 sm:hidden">
        <ul class="flex flex-col gap-1 px-6 py-4">
            @foreach ($navItems as $item)
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                        class="block py-2 text-sm text-neutral-600 hover:text-neutral-900 aria-[current=page]:font-medium aria-[current=page]:text-accent"
                    >
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
            <li>
                <a
                    href="{{ route('contact') }}"
                    @if (request()->routeIs('contact')) aria-current="page" @endif
                    class="block py-2 text-sm font-medium text-accent aria-[current=page]:underline"
                >
                    Contact
                </a>
            </li>
        </ul>
    </div>
</nav>
