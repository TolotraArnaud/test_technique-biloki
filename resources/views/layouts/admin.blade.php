<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Biloki</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">

        {{-- ═══════════════════════════════════════
        SIDEBAR
        ═══════════════════════════════════════ --}}
        <aside class="flex flex-col w-64 shrink-0 bg-[#0f1e3c] shadow-2xl">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-6 py-6 border-b border-white/10">
                <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0v10l-8 4m0-10L4 7m8 10V7" />
                    </svg>
                </div>
                <span class="text-white text-xl font-bold tracking-tight">Biloki</span>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

                @php
                    $navLinks = [
                        [
                            'route' => 'admin.dashboard',
                            'label' => 'Dashboard',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                        ],
                        [
                            'route' => 'admin.products.index',
                            'label' => 'Produits',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0v10l-8 4m0-10L4 7m8 10V7"/>',
                        ],
                        [
                            'route' => 'admin.stock.index',
                            'label' => 'Stock',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                        ],
                        [
                            'route' => 'admin.clients.index',
                            'label' => 'Clients',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                        ],
                        // [
                        //     'route' => 'admin.import.index',
                        //     'label' => 'Import CSV',
                        //     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>',
                        // ],
                    ];
                @endphp

                @foreach ($navLinks as $link)
                            @php
                                // $isActive = 
                                $isActive = request()->routeIs($link['route']) || request()->routeIs($link['route'] . '.*');
                            @endphp
                            <a href="{{ route($link['route']) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                                                                                  {{ $isActive
                    ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30'
                    : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    {!! $link['icon'] !!}
                                </svg>
                                {{ $link['label'] }}
                                @if ($isActive)
                                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></span>
                                @endif
                            </a>
                @endforeach
            </nav>

            {{-- Déconnexion --}}
            <div class="px-4 py-5 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300
                               hover:bg-red-500/20 hover:text-red-400 transition-all duration-200 group">
                        <svg class="w-5 h-5 shrink-0 group-hover:rotate-12 transition-transform duration-200"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        {{-- ═══════════════════════════════════════
        ZONE PRINCIPALE
        ═══════════════════════════════════════ --}}
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            {{-- HEADER --}}
            <header
                class="flex items-center justify-between px-8 py-4 bg-white border-b border-slate-100 shadow-sm shrink-0">

                {{-- Titre de la page --}}
                <div>
                    <h1 class="text-xl font-bold text-[#0f1e3c] tracking-tight">@yield('title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400 mt-0.5">@yield('subtitle', 'Tableau de bord administrateur')</p>
                </div>

                {{-- Infos utilisateur --}}
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-[#0f1e3c]">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400">{{ Auth::user()->email }}</p>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- FLASH MESSAGES --}}
            @if (session('success') || session('error'))
                <div class="px-8 pt-5 space-y-2 shrink-0">
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition
                            class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 shadow-sm">
                            <svg class="mt-0.5 w-5 h-5 shrink-0 text-green-500" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="flex-1">{{ session('success') }}</span>
                            <button @click="show = false" class="text-green-400 hover:text-green-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition
                            class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
                            <svg class="mt-0.5 w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="flex-1">{{ session('error') }}</span>
                            <button @click="show = false" class="text-red-400 hover:text-red-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- CONTENU --}}
            <main class="flex-1 overflow-y-auto px-8 py-6">
                @yield('content')
            </main>

        </div>{{-- end zone principale --}}
    </div>{{-- end flex wrapper --}}

</body>

</html>