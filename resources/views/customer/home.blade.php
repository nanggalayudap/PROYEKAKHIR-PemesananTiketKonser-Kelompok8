<x-eventra-layout title="Beranda">
    <x-eventra-banner />

    {{-- Navigasi 3 bagian dalam satu halaman --}}
    <div class="mb-8 flex justify-center" x-data="{ tab: 'unggulan' }">
        <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-full border border-[#E2E7F5] bg-white p-1 shadow-sm">
            <a href="#unggulan" @click="tab = 'unggulan'"
               :class="tab === 'unggulan' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150">Konser Unggulan</a>
            <a href="#rekomendasi" @click="tab = 'rekomendasi'"
               :class="tab === 'rekomendasi' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150">Rekomendasi</a>
            <a href="#daftar-konser" @click="tab = 'daftar'"
               :class="tab === 'daftar' ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]'"
               class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150">Jadwal Mendatang</a>
        </div>
    </div>

    @if ($featured)
        <section id="unggulan" class="scroll-mt-20 overflow-hidden rounded-2xl bg-[#23238E] text-white shadow-sm">
            <div class="grid md:grid-cols-2">
                <div class="flex flex-col justify-center p-8 md:p-12">
                    <span class="inline-block w-fit rounded-full bg-[#FCE2C1] px-3 py-1 text-xs font-bold text-[#23238E]">Konser Unggulan</span>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">{{ $featured->title }}</h1>
                    <p class="mt-3 text-[#E0EEFF]">{{ $featured->lineup }}</p>
                    <p class="mt-4 text-sm text-[#E0EEFF]/90">{{ $featured->event_date->format('d M Y, H:i') }} WIB &middot; {{ $featured->venue }}, {{ $featured->city }}</p>
                    <div>
                        <a href="{{ route('concerts.show', $featured) }}"
                           class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#23238E] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#FCE2C1] hover:shadow-md">
                            Lihat Detail
                           
                        </a>
                    </div>
                </div>
                @if ($featured->banner)
                    <div class="overflow-hidden">
                        <img src="{{ asset('storage/' . $featured->banner) }}" alt="{{ $featured->title }}" class="h-full min-h-60 w-full object-cover transition-transform duration-500 hover:scale-105">
                    </div>
                @endif
            </div>
        </section>
    @else
        <section id="unggulan" class="scroll-mt-20 rounded-2xl bg-[#23238E] p-12 text-white shadow-sm">
            <h1 class="text-3xl font-bold">Selamat datang di Eventra</h1>
            <p class="mt-2 text-[#E0EEFF]">Belum ada konser yang tayang. Pantau terus ya.</p>
        </section>
    @endif

    <section id="rekomendasi" class="mt-12 scroll-mt-20">
        <div class="flex items-end justify-between">
            <h2 class="text-2xl font-bold tracking-tight text-[#23238E]">Rekomendasi konser</h2>
            <a href="{{ route('concerts.index') }}" class="text-sm font-semibold text-[#3C84D8] transition-colors hover:text-[#23238E] hover:underline">Lihat semua</a>
        </div>
        <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($recommended as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @empty
                <p class="col-span-full text-[#646B8A]">Belum ada rekomendasi.</p>
            @endforelse
        </div>
    </section>

    <section id="daftar-konser" class="mt-12 scroll-mt-20">
        <h2 class="text-2xl font-bold tracking-tight text-[#23238E]">Konser yang akan datang</h2>
        <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($upcomingList as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @empty
                <p class="col-span-full text-[#646B8A]">Belum ada konser lain yang dijadwalkan.</p>
            @endforelse
        </div>
    </section>
</x-eventra-layout>
