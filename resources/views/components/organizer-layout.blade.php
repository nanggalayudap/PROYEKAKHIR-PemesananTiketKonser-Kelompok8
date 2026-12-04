@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' — ' : '' }}Organizer · Eventra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}@media(min-width:1024px){.sidebar-sticky{position:sticky;top:4rem;height:calc(100vh - 4rem);overflow-y:auto}}</style>
</head>
<body class="min-h-screen bg-[#F6F8FC] text-[#18184A] antialiased selection:bg-[#23238E] selection:text-white">

    {{-- Top bar --}}
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E2E7F5] bg-white/95 px-4 backdrop-blur sm:px-6">
        <div class="flex items-center gap-3">
            <button type="button" class="rounded-xl border border-[#E2E7F5] p-2 text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E] lg:hidden" x-data @click="$dispatch('toggle-sidebar')" aria-label="Toggle Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-2.5">
                <x-application-logo class="h-9 w-auto" />
                <span class="rounded-full bg-[#F5A4E3]/40 px-2.5 py-0.5 text-xs font-bold text-[#23238E]">Event Organizer</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="hidden rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3 py-1.5 text-xs font-semibold text-[#3C84D8] transition hover:border-[#3C84D8] hover:text-[#23238E] sm:inline-flex sm:items-center sm:gap-1.5">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Situs
            </a>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = ! open"
                        class="flex items-center gap-2 rounded-xl border border-[#E2E7F5] bg-white py-1.5 pl-2 pr-3 text-sm font-semibold text-[#18184A] transition hover:border-[#3C84D8]">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#23238E] text-xs font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden max-w-[130px] truncate sm:inline">{{ Auth::user()->name }}</span>
                    <svg class="h-4 w-4 text-[#646B8A]" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                </button>
                <div x-show="open" x-cloak x-transition
                     class="absolute right-0 z-20 mt-2 w-52 overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white py-1.5 shadow-lg">
                    <div class="border-b border-[#E2E7F5] px-4 py-2">
                        <p class="truncate text-xs font-bold text-[#18184A]">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-[#646B8A]">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-medium text-[#18184A] hover:bg-[#F6F8FC] hover:text-[#23238E]">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-medium text-[#BE123C] hover:bg-[#FFE4E6]">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-4rem)]" x-data="{ open: window.innerWidth >= 1024 }" @toggle-sidebar.window="open = !open">

        {{-- Sidebar --}}
        <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
               class="sidebar-sticky fixed inset-y-0 top-16 z-20 flex w-64 shrink-0 flex-col border-r border-[#E2E7F5] bg-white pt-5 pb-6 transition-transform duration-200 ease-in-out lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0 lg:overflow-y-auto">
            <p class="px-5 pb-2 text-[11px] font-bold uppercase tracking-wider text-[#646B8A]">Menu Organizer</p>
            <nav class="flex-1 space-y-1 px-3">
                <a href="{{ route('organizer.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs('organizer.dashboard') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('organizer.concerts.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs('organizer.concerts.*', 'organizer.ticket-types.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                    Konser Saya
                </a>
                <a href="{{ route('organizer.attendees.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs('organizer.attendees.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Penonton &amp; Pendapatan
                </a>
                <a href="{{ route('organizer.checkin.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs('organizer.checkin.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    Check-In Gate
                </a>
                <a href="{{ route('organizer.scanners.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs('organizer.scanners.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Manajemen Scanner
                </a>
            </nav>

            <div class="mt-auto border-t border-[#E2E7F5] px-3 pt-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#3C84D8] hover:bg-[#F6F8FC] hover:text-[#23238E]">
                    Kembali ke situs publik
                </a>
            </div>
        </aside>

        {{-- Overlay mobile --}}
        <div x-show="open" @click="open = false" class="fixed inset-0 z-10 bg-black/30 lg:hidden" x-cloak></div>

        {{-- Main content --}}
        <main class="flex-1 overflow-auto px-4 py-8 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-[#15803D]/20 bg-[#DCFCE7] px-4 py-3 text-sm font-medium text-[#15803D]">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm font-medium text-[#BE123C]">{{ session('error') }}</div>
            @endif

            {{ $slot }}
        </main>
    </div>
    <x-confirm-modal />
</body>
</html>
