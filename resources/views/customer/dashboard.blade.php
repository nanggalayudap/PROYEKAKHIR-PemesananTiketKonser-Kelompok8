<x-eventra-layout title="Tiket Saya & Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-[#646B8A]">Ringkasan pesanan dan E-Ticket aktif milikmu.</p>
        </div>
        @include('customer.partials.profile-nav')
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <a href="#tiket-aktif" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md">
            <p class="text-3xl font-bold text-[#23238E]">{{ $stats['tickets'] }}</p>
            <p class="text-sm text-[#646B8A]">Tiket aktif</p>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md">
            <p class="text-3xl font-bold text-[#9A4D00]">{{ $stats['pending'] }}</p>
            <p class="text-sm text-[#646B8A]">Menunggu pembayaran (15 menit)</p>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md">
            <p class="text-3xl font-bold text-[#23238E]">{{ $stats['waiting'] }}</p>
            <p class="text-sm text-[#646B8A]">Menunggu verifikasi</p>
        </a>
    </div>

    {{-- Tagihan Pending (15 Menit) --}}
    @if ($pendingOrders->isNotEmpty())
        <section class="mt-8 space-y-3">
            @foreach ($pendingOrders as $pending)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#FCE2C1] bg-[#FCE2C1]/45 px-5 py-4 text-sm">
                    <div>
                        <p class="font-bold text-[#9A4D00]">Menunggu Pembayaran &middot; {{ $pending->order_code }}</p>
                        <p class="text-xs text-[#18184A]">
                            {{ $pending->concert->title }} &middot; {{ $pending->tickets_count }} tiket &middot;
                            Berakhir pukul <strong>{{ $pending->expires_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</strong>
                        </p>
                    </div>
                    <a href="{{ route('orders.payment', $pending) }}"
                       class="rounded-xl bg-[#23238E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#3C84D8]">
                        Bayar Sekarang
                    </a>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Tiket Saya (E-Ticket Aktif) --}}
    <section id="tiket-aktif" class="mt-10 scroll-mt-20">
        <h2 class="text-xl font-bold text-[#23238E]">Tiket Saya</h2>

        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            @forelse ($tickets as $ticket)
                <article class="overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md">
                    <div class="bg-[#23238E] px-4 py-2.5 text-white">
                        <p class="font-semibold">{{ $ticket->order->concert->title }}</p>
                        <p class="text-xs text-[#E0EEFF]">{{ $ticket->ticketType->name }}</p>
                    </div>
                    <div class="flex items-center justify-between gap-4 p-4 text-sm">
                        <div class="space-y-1">
                            <p class="font-medium text-[#18184A]">{{ $ticket->attendee_name }}</p>
                            <p class="text-[#646B8A]">{{ $ticket->order->concert->event_date->format('d M Y, H:i') }}</p>
                            <a href="{{ route('orders.eticket', $ticket->order) }}" class="mt-2 inline-block font-semibold text-[#3C84D8] hover:text-[#23238E] hover:underline">Lihat / Unduh Tiket</a>
                        </div>
                        @if ($ticket->order->status === 'paid')
                            <div class="flex shrink-0 flex-col items-center border-l-2 border-dashed border-[#E2E7F5] pl-4">
                                <img
                                    src="https://quickchart.io/qr?text={{ urlencode($ticket->ticket_code) }}&dark=23238E&light=FFFFFF&margin=2&size=240"
                                    onerror="this.onerror=null; this.src='https://api.qrserver.com/v1/create-qr-code/?size=240x240&color=23238E&bgcolor=FFFFFF&data={{ urlencode($ticket->ticket_code) }}';"
                                    alt="QR {{ $ticket->ticket_code }}"
                                    class="h-24 w-24 rounded-xl border border-[#E2E7F5] bg-white p-1"
                                >
                                <p class="mt-1.5 font-mono text-xs font-bold tracking-wider text-[#23238E]">{{ $ticket->ticket_code }}</p>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-[#E2E7F5] bg-white p-8 text-center text-sm text-[#646B8A]">
                    Belum ada tiket aktif. Tiket muncul di sini setelah pembayaran disetujui.
                </p>
            @endforelse
        </div>

        <div class="mt-6">{{ $tickets->links() }}</div>
    </section>

    {{-- Pesanan Terakhir --}}
    <section class="mt-10">
        <div class="flex items-end justify-between">
            <h2 class="text-xl font-bold text-[#23238E]">Pesanan terakhir</h2>
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-[#3C84D8] hover:underline">Lihat semua</a>
        </div>
        <div class="mt-3 divide-y divide-[#E2E7F5] rounded-2xl border border-[#E2E7F5] bg-white text-sm shadow-sm">
            @forelse ($recentOrders as $order)
                <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between gap-3 px-4 py-3 transition-colors hover:bg-[#F6F8FC]">
                    <span><span class="font-medium">{{ $order->concert->title }}</span> <span class="text-[#646B8A]">&middot; {{ $order->tickets_count }} tiket</span></span>
                    @include('customer.partials.status-badge', ['status' => $order->effectiveStatus()])
                </a>
            @empty
                <p class="px-4 py-6 text-center text-[#646B8A]">Belum ada pesanan.</p>
            @endforelse
        </div>
    </section>
</x-eventra-layout>
