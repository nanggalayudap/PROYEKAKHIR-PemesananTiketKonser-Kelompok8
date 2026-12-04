@props(['title' => null])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' - ' : '' }}Eventra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="min-h-screen overflow-x-hidden bg-[#F6F8FC] text-[#18184A] antialiased selection:bg-[#23238E] selection:text-white">
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-30 border-b border-[#E2E7F5] bg-white/95 backdrop-blur print:hidden">
        <nav class="flex h-16 w-full items-center justify-between gap-4 px-4 sm:px-6 lg:px-10 xl:px-12">
            {{-- Brand Logo & Slogan (Left) --}}
            <div class="flex flex-1 items-center">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 transition-transform hover:scale-[1.02]">
                    <x-application-logo class="h-12 w-auto" style="height: 4rem; width: auto;" />
                    <span class="hidden border-l border-[#E2E7F5] pl-2.5 text-xs font-semibold tracking-tight text-[#646B8A] sm:inline-block">
                        Amankan Tiketmu, <span class="text-[#23238E]">Rasakan Panggungnya.</span>
                    </span>
                </a>
            </div>

            {{-- 3 Menu Utama (Center, Desktop) --}}
            <div class="hidden shrink-0 items-center justify-center md:flex">
                <div class="flex items-center gap-1 rounded-full border border-[#E2E7F5] bg-[#F6F8FC] p-1">
                    <a href="{{ route('home') }}"
                       class="rounded-full px-4 py-1.5 text-sm font-semibold transition-all duration-150 {{ request()->routeIs('home') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-white hover:text-[#23238E]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('concerts.index') }}"
                       class="rounded-full px-4 py-1.5 text-sm font-semibold transition-all duration-150 {{ request()->routeIs('concerts.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-white hover:text-[#23238E]' }}">
                        Daftar Konser
                    </a>
                    <a href="{{ route('about') }}"
                       class="rounded-full px-4 py-1.5 text-sm font-semibold transition-all duration-150 {{ request()->routeIs('about', 'privacy') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-white hover:text-[#23238E]' }}">
                        Tentang
                    </a>
                </div>
            </div>

            {{-- Right Actions (Desktop) --}}
            <div class="hidden flex-1 items-center justify-end gap-3 md:flex">

                @auth
                    @hasanyrole('admin|organizer|scanner')
                        <a href="{{ route('dashboard') }}"
                           class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3.5 py-1.5 text-sm font-semibold text-[#23238E] transition hover:border-[#3C84D8] hover:bg-[#E0EEFF]">
                            @role('admin')
                                Panel Admin
                            @elseif(auth()->user()->hasRole('organizer'))
                                Panel EO
                            @else
                                Panel Scanner
                            @endrole
                        </a>
                    @endhasanyrole

                    {{-- Pop-Sticker User Profile Dropdown --}}
                    @php $inProfileMenu = request()->routeIs('profile.*', 'customer.dashboard', 'tickets.*', 'orders.*'); @endphp
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = ! open"
                                class="flex items-center gap-2 rounded-xl border py-1.5 pl-2 pr-3 text-sm font-semibold transition {{ $inProfileMenu ? 'border-[#23238E] bg-[#E0EEFF]/60 text-[#23238E]' : 'border-[#E2E7F5] bg-white text-[#18184A] hover:border-[#23238E]' }}">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#23238E] text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 text-[#646B8A]" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition
                             class="absolute right-0 z-20 mt-2 w-56 overflow-hidden rounded-2xl border-2 border-[#23238E] bg-white py-1.5 shadow-[4px_4px_0px_#23238E]">
                            <div class="border-b border-[#E2E7F5] px-4 py-2.5">
                                <p class="truncate text-xs font-bold text-[#23238E]">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-[#646B8A]">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-medium text-[#18184A] transition hover:bg-[#F6F8FC] hover:text-[#23238E]">
                                Profil Saya
                            </a>
                            @role('customer')
                                <a href="{{ route('tickets.index') }}" class="block px-4 py-2 text-sm font-medium text-[#18184A] transition hover:bg-[#F6F8FC] hover:text-[#23238E]">
                                    Tiket Saya
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm font-medium text-[#18184A] transition hover:bg-[#F6F8FC] hover:text-[#23238E]">
                                    Riwayat Pesanan
                                </a>
                            @endrole
                            <div class="my-1 border-t border-[#E2E7F5]"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-[#BE123C] transition hover:bg-[#FFE4E6]">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-[#23238E] transition hover:bg-[#F6F8FC]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3C84D8]">Daftar</a>
                @endauth
            </div>

            {{-- Mobile Hamburger --}}
            <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka menu"
                    class="inline-flex items-center justify-center rounded-xl border border-[#E2E7F5] p-2 text-[#18184A] hover:bg-[#F6F8FC] md:hidden">
                <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        {{-- Mobile Menu Drawer --}}
        <div x-show="mobileOpen" x-cloak x-transition class="border-t border-[#E2E7F5] bg-white px-4 py-3 md:hidden">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-[#E0EEFF] text-[#23238E]' : 'text-[#646B8A]' }}">Beranda</a>
                <a href="{{ route('concerts.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('concerts.*') ? 'bg-[#E0EEFF] text-[#23238E]' : 'text-[#646B8A]' }}">Daftar Konser</a>
                <a href="{{ route('about') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('about', 'privacy') ? 'bg-[#E0EEFF] text-[#23238E]' : 'text-[#646B8A]' }}">Tentang</a>
                @auth
                    <div class="my-2 border-t border-[#E2E7F5] pt-2 space-y-1">
                        @hasanyrole('admin|organizer|scanner')
                            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#23238E]">Panel Dashboard</a>
                        @endhasanyrole
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#18184A]">Profil Saya</a>
                        @role('customer')
                            <a href="{{ route('tickets.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#18184A]">Tiket Saya</a>
                            <a href="{{ route('orders.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#18184A]">Riwayat Pesanan</a>
                        @endrole
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-[#BE123C]">Keluar</button>
                        </form>
                    </div>
                @else
                    <div class="mt-3 flex gap-2 border-t border-[#E2E7F5] pt-3">
                        <a href="{{ route('login') }}" class="flex-1 rounded-xl border border-[#E2E7F5] py-2 text-center text-sm font-semibold text-[#23238E]">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 rounded-xl bg-[#23238E] py-2 text-center text-sm font-semibold text-white">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="w-full px-4 py-8 sm:px-6 lg:px-10 xl:px-12">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-[#15803D]/20 bg-[#DCFCE7] px-4 py-3 text-sm font-medium text-[#15803D] print:hidden">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm font-medium text-[#BE123C] print:hidden">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    <x-footer />
    <x-confirm-modal />
</body>
</html>
