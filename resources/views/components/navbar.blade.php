@props(['transparent' => false])

@php
    $links = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Facilities', 'route' => 'facilities'],
        ['label' => 'Products', 'route' => 'products'],
        ['label' => 'Sustainability', 'route' => 'sustainability'],
        ['label' => 'Achievements', 'route' => 'achievements'],
        ['label' => 'Insights', 'route' => 'insights'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<header data-site-header data-transparent="{{ $transparent ? 'true' : 'false' }}" @class([
    'inset-x-0 top-0 z-50 transition-all duration-400 ease-out',
    'absolute border-b border-transparent bg-transparent' => $transparent,
    'sticky border-b border-forest/50 bg-primary/88 backdrop-blur-xl shadow-glow-sm' => !$transparent,
])>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
            class="group flex items-center gap-3 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/50">
            <x-logo class="h-9 w-auto text-mint transition group-hover:text-emerald sm:h-10" />
            <span class="font-serif text-xl tracking-tight text-mint sm:text-2xl">Posh Shop <span
                    class="text-emerald">Group</span></span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @if (request()->routeIs($link['route'])) aria-current="page" @endif
                    class="nav-link font-medium tracking-wide">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        {{--  <div class="flex items-center gap-2 sm:gap-3">
            <button type="button" data-search-toggle
                class="rounded-full border border-mint/25 p-2 text-mint transition hover:border-emerald hover:text-emerald focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                aria-expanded="false" aria-controls="site-search">
                <span class="sr-only">Open search</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    aria-hidden="true">
                    <path stroke-linecap="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                </svg>
            </button>  --}}

        {{--  <div class="relative hidden sm:block">
                <button
                    type="button"
                    data-lang-toggle
                    class="inline-flex items-center gap-2 rounded-full border border-mint/25 px-3 py-1.5 text-sm font-medium text-mint transition hover:border-emerald hover:text-emerald focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    EN
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                    </svg>
                </button>
                <div data-lang-menu class="absolute right-0 z-50 mt-2 hidden min-w-[9rem] rounded-lg border border-mint/20 bg-primary/95 py-2 shadow-glow backdrop-blur-md">
                    <span class="block px-4 py-2 text-xs uppercase tracking-widest text-mint/50">Language</span>
                    <a href="#" class="block px-4 py-2 text-sm text-mint hover:bg-forest/60">English</a>
                    <a href="#" class="block px-4 py-2 text-sm text-mint/80 hover:bg-forest/60">中文</a>
                    <a href="#" class="block px-4 py-2 text-sm text-mint/80 hover:bg-forest/60">Español</a>
                </div>
            </div>  --}}

        <button type="button" data-mobile-toggle
            class="inline-flex items-center justify-center rounded-full border border-mint/25 p-2 text-mint transition hover:border-emerald hover:text-emerald focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald/40 lg:hidden"
            aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Toggle menu</span>
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>
    </div>

    <div id="site-search" data-search-panel class="hidden border-t border-forest/60 bg-primary/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <label class="sr-only" for="global-search">Search</label>
            <input id="global-search" data-search-input type="search"
                placeholder="Search programs, facilities, or compliance" class="input-premium flex-1">
        </div>
    </div>

    <div id="mobile-menu" data-mobile-panel
        class="hidden border-t border-forest/60 bg-primary/98 backdrop-blur-lg lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Mobile primary">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                    class="rounded-lg px-3 py-3 text-lg font-medium text-mint transition hover:bg-forest/50 hover:text-mint">{{ $link['label'] }}</a>
            @endforeach
            <div class="mt-4 border-t border-forest/60 pt-4">
                <p class="px-3 text-xs uppercase tracking-widest text-mint/50">Language</p>
                <div class="mt-2 flex flex-wrap gap-2 px-3">
                    <span class="rounded-full bg-emerald px-3 py-1 text-xs font-semibold text-primary">EN</span>
                    <a href="#"
                        class="rounded-full border border-mint/30 px-3 py-1 text-xs text-mint/80 hover:border-emerald">中文</a>
                    <a href="#"
                        class="rounded-full border border-mint/30 px-3 py-1 text-xs text-mint/80 hover:border-emerald">ES</a>
                </div>
            </div>
        </nav>
    </div>
</header>
