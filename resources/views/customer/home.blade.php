<x-eventra-layout title="Beranda">
    <x-eventra-banner />

    {{-- Navigasi 3 bagian dalam satu halaman --}}
    <div class="mb-6 flex justify-center sm:mb-8" x-data="{ tab: 'unggulan' }">
        <div class="inline-flex max-w-full flex-wrap items-center justify-center gap-1 rounded-full border border-[#E2E7F5] bg-white p-1 shadow-sm">
            <a href="#unggulan" @click="tab = 'unggulan'"
               :class="tab === 'unggulan' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition-all duration-150 sm:px-4 sm:text-xs">Konser Unggulan</a>
            <a href="#rekomendasi" @click="tab = 'rekomendasi'"
               :class="tab === 'rekomendasi' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition-all duration-150 sm:px-4 sm:text-xs">Rekomendasi</a>
            <a href="#daftar-konser" @click="tab = 'daftar'"
               :class="tab === 'daftar' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition-all duration-150 sm:px-4 sm:text-xs">Jadwal Mendatang</a>
        </div>
    </div>

    @if ($featured)
        <section id="unggulan" class="scroll-mt-20 overflow-hidden rounded-2xl bg-[#23238E] text-white shadow-sm">
            <div class="grid md:grid-cols-2">
                <div class="order-2 flex flex-col justify-center p-5 sm:p-8 md:order-1 md:p-12">
                    <span class="inline-block w-fit rounded-full bg-[#FCE2C1] px-3 py-1 text-[11px] font-bold text-[#23238E] sm:text-xs">Konser Unggulan</span>
                    <h1 class="mt-2.5 text-2xl font-bold tracking-tight sm:mt-3 sm:text-3xl md:text-4xl">{{ $featured->title }}</h1>
                    <p class="mt-2 text-sm text-[#E0EEFF] sm:mt-3 sm:text-base">{{ $featured->lineup }}</p>
                    <p class="mt-3 text-xs text-[#E0EEFF]/90 sm:mt-4 sm:text-sm">{{ $featured->event_date->format('d M Y, H:i') }} WIB &middot; {{ $featured->venue }}, {{ $featured->city }}</p>
                    <div>
                        <a href="{{ route('concerts.show', $featured) }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-semibold text-[#23238E] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#FCE2C1] hover:shadow-md sm:mt-6 sm:px-5 sm:py-2.5 sm:text-sm">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @if ($featured->bannerUrl())
                    <div class="order-1 overflow-hidden md:order-2">
                        <img src="{{ $featured->bannerUrl() }}" alt="{{ $featured->title }}" class="h-44 w-full object-cover transition-transform duration-500 hover:scale-105 sm:h-64 md:h-full md:min-h-60">
                    </div>
                @endif
            </div>
        </section>
    @else
        <section id="unggulan" class="scroll-mt-20 rounded-2xl bg-[#23238E] p-6 text-white shadow-sm sm:p-12">
            <h1 class="text-2xl font-bold sm:text-3xl">Selamat datang di Eventra</h1>
            <p class="mt-2 text-sm text-[#E0EEFF] sm:text-base">Belum ada konser yang tayang. Pantau terus ya.</p>
        </section>
    @endif

    <section id="rekomendasi" class="mt-8 scroll-mt-20 sm:mt-12">
        <div class="flex items-end justify-between gap-2">
            <h2 class="text-lg font-bold tracking-tight text-[#23238E] sm:text-2xl">Rekomendasi konser</h2>
            <a href="{{ route('concerts.index') }}" class="shrink-0 text-xs font-semibold text-[#3C84D8] transition-colors hover:text-[#23238E] hover:underline sm:text-sm">Lihat semua</a>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:mt-5 sm:gap-5 lg:grid-cols-4 lg:gap-6">
            @forelse ($recommended as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @empty
                <p class="col-span-full text-sm text-[#646B8A]">Belum ada rekomendasi.</p>
            @endforelse
        </div>
    </section>

    <section id="daftar-konser" class="mt-8 scroll-mt-20 sm:mt-12">
        <h2 class="text-lg font-bold tracking-tight text-[#23238E] sm:text-2xl">Konser yang akan datang</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:mt-5 sm:gap-5 lg:grid-cols-3 lg:gap-6">
            @forelse ($upcomingList as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @empty
                <p class="col-span-full text-sm text-[#646B8A]">Belum ada konser lain yang dijadwalkan.</p>
            @endforelse
        </div>
    </section>
</x-eventra-layout>
