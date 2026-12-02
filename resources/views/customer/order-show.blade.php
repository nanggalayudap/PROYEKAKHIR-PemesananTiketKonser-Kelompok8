@php $status = $order->effectiveStatus(); @endphp
<x-eventra-layout :title="'Pesanan ' . $order->order_code">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('orders.index') }}" class="text-sm text-[#3C84D8] hover:underline">Pesanan Saya</a>

        <div class="mt-4 flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">{{ $order->order_code }}</h1>
                <p class="text-[#646B8A]">{{ $order->concert->title }} &middot; {{ $order->concert->event_date->format('d M Y, H:i') }}</p>
            </div>
            @include('customer.partials.status-badge', ['status' => $status])
        </div>

        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm text-sm">
            @if ($status === 'pending')
                <p>Pesanan menunggu pembayaran sampai {{ $order->expires_at->format('d M Y, H:i') }}.</p>
                @can('pay', $order)
                    <a href="{{ route('orders.payment', $order) }}" class="mt-3 inline-block rounded bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Bayar sekarang</a>
                @endcan
            @elseif ($status === 'waiting_verification')
                <p>Bukti pembayaran sudah diterima. Penyelenggara sedang memeriksanya.</p>
            @elseif ($status === 'paid')
                <p>Pembayaran disetujui. E-ticket sudah terbit.</p>
                @can('viewEticket', $order)
                    <a href="{{ route('orders.eticket', $order) }}" class="mt-3 inline-block rounded bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Lihat dan unduh E-Ticket</a>
                @endcan
            @elseif ($status === 'rejected')
                <p>Pembayaran ditolak oleh penyelenggara dan kuota tiket dikembalikan. Jika masih ingin membeli, silakan buat pesanan baru.</p>
                <a href="{{ route('concerts.show', $order->concert) }}" class="mt-3 inline-block rounded bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Buat pesanan baru</a>
            @else
                <p>Batas waktu pembayaran 1 jam (60 menit) telah habis, pesanan dibatalkan dan kuota dikembalikan.</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <a href="{{ route('concerts.show', $order->concert) }}" class="inline-block rounded-xl bg-[#23238E] px-4 py-2 font-semibold text-white transition hover:bg-[#3C84D8]">Buat pesanan baru</a>
                    @can('delete', $order)
                        <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus riwayat pesanan kedaluwarsa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl bg-[#FFE4E6] px-4 py-2 font-bold text-[#BE123C] transition hover:bg-[#BE123C] hover:text-white">
                                Hapus Riwayat
                            </button>
                        </form>
                    @endcan
                </div>
            @endif
        </div>

        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Rincian tiket</h2>
            <ul class="mt-3 divide-y divide-[#E2E7F5] text-sm">
                @foreach ($order->tickets as $ticket)
                    <li class="flex justify-between py-2">
                        <span>{{ $ticket->attendee_name }} <span class="text-[#646B8A]">({{ $ticket->ticketType->name }})</span></span>
                        @if ($status === 'paid')<span class="font-mono text-xs">{{ $ticket->ticket_code }}</span>@endif
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 flex justify-between border-t border-[#E2E7F5] pt-3 text-sm font-semibold">
                <span>Total</span><span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </p>
        </div>
    </div>
</x-eventra-layout>
