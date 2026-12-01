<x-eventra-layout title="Dashboard">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Halo, {{ auth()->user()->name }}</h1>
    <p class="mt-1 text-[#646B8A]">Ringkasan tiket dan pesananmu.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('tickets.index') }}" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm hover:border-[#3C84D8]">
            <p class="text-3xl font-bold text-[#23238E]">{{ $stats['tickets'] }}</p>
            <p class="text-sm text-[#646B8A]">Tiket aktif</p>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm hover:border-[#3C84D8]">
            <p class="text-3xl font-bold text-[#9A4D00]">{{ $stats['pending'] }}</p>
            <p class="text-sm text-[#646B8A]">Menunggu pembayaran</p>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm hover:border-[#3C84D8]">
            <p class="text-3xl font-bold text-[#23238E]">{{ $stats['waiting'] }}</p>
            <p class="text-sm text-[#646B8A]">Menunggu verifikasi</p>
        </a>
    </div>

    <section class="mt-10">
        <div class="flex items-end justify-between">
            <h2 class="text-xl font-bold text-[#23238E]">Pesanan terakhir</h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-[#3C84D8] hover:underline">Riwayat pemesanan</a>
        </div>
        <div class="mt-3 divide-y divide-[#E2E7F5] rounded-lg border border-[#E2E7F5] bg-white text-sm">
            @forelse ($recentOrders as $order)
                <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-[#F6F8FC]">
                    <span><span class="font-medium">{{ $order->concert->title }}</span> <span class="text-[#646B8A]">&middot; {{ $order->tickets_count }} tiket</span></span>
                    @include('customer.partials.status-badge', ['status' => $order->effectiveStatus()])
                </a>
            @empty
                <p class="px-4 py-6 text-center text-[#646B8A]">Belum ada pesanan.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-xl font-bold text-[#23238E]">Rekomendasi konser</h2>
        <div class="mt-3 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($recommended as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @endforeach
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-xl font-bold text-[#23238E]">Konser terbaru</h2>
        <div class="mt-3 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($latest as $concert)
                @include('customer.partials.concert-card', ['concert' => $concert])
            @endforeach
        </div>
    </section>
</x-eventra-layout>
