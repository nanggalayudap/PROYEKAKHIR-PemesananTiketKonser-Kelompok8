@php $status = $order->effectiveStatus(); @endphp
<x-eventra-layout :title="'Pesanan ' . $order->order_code">
    <div class="w-full">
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
                <p>Pesanan menunggu pembayaran sampai {{ $order->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB.</p>
                @can('pay', $order)
                    <div class="mt-3 flex flex-wrap items-center gap-2.5"
                         x-data="{
                             checking: false,
                             msg: '',
                             async checkNow() {
                                 this.checking = true;
                                 this.msg = '';
                                 try {
                                     const res = await fetch('{{ route('orders.check-status', $order) }}', {
                                         method: 'POST',
                                         headers: {
                                             'Content-Type': 'application/json',
                                             'Accept': 'application/json',
                                             'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                             'X-Requested-With': 'XMLHttpRequest',
                                         },
                                     });
                                     const data = await res.json();
                                     if (res.ok && (data.paid || data.status === 'expired')) {
                                         window.location.href = data.redirect_url;
                                         return;
                                     }
                                     this.msg = 'Status masih menunggu pembayaran.';
                                 } catch {
                                     this.msg = 'Gagal memeriksa status pembayaran.';
                                 } finally {
                                     this.checking = false;
                                 }
                             }
                         }">
                        <a href="{{ route('orders.payment', $order) }}" class="inline-block rounded-xl bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Bayar sekarang</a>
                        @if ($order->midtrans_order_id)
                            <button type="button" @click="checkNow()" :disabled="checking"
                                    class="rounded-xl border border-[#23238E] px-4 py-2 font-semibold text-[#23238E] hover:bg-[#E0EEFF] disabled:opacity-60">
                                <span x-text="checking ? 'Mengecek...' : 'Cek Status Pembayaran'"></span>
                            </button>
                        @endif
                        <p x-show="msg" x-cloak class="w-full text-xs text-[#646B8A]" x-text="msg"></p>
                    </div>
                @endcan
            @elseif ($status === 'paid')
                <p>Pembayaran disetujui. E-ticket sudah terbit.</p>
                @can('viewEticket', $order)
                    <a href="{{ route('orders.eticket', $order) }}" class="mt-3 inline-block rounded bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Lihat dan unduh E-Ticket</a>
                @endcan
            @elseif ($status === 'rejected')
                <p>Pembayaran dibatalkan dan kuota tiket dikembalikan. Jika masih ingin membeli, silakan buat pesanan baru.</p>
                <a href="{{ route('concerts.show', $order->concert) }}" class="mt-3 inline-block rounded bg-[#23238E] px-4 py-2 font-medium text-white hover:bg-[#3C84D8]">Buat pesanan baru</a>
            @else
                <p>Batas waktu pembayaran 15 menit telah habis, pesanan dibatalkan dan kuota dikembalikan.</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <a href="{{ route('concerts.show', $order->concert) }}" class="inline-block rounded-xl bg-[#23238E] px-4 py-2 font-semibold text-white transition hover:bg-[#3C84D8]">Buat pesanan baru</a>
                    @can('delete', $order)
                        <form method="POST" action="{{ route('orders.destroy', $order) }}"
                              data-confirm="Riwayat pesanan kedaluwarsa ini akan dihapus permanen."
                              data-confirm-title="Hapus Riwayat Pesanan"
                              data-confirm-btn="Ya, Hapus"
                              data-confirm-variant="danger">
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
            @if ($order->identityCardUrl())
                <div class="mt-3 border-t border-[#E2E7F5] pt-3 text-xs text-[#646B8A]" x-data="{ showIdentity: false }">
                    <span>Foto identitas sudah diunggah.</span>
                    <button type="button" @click="showIdentity = true" class="ml-1 font-medium text-[#3C84D8] underline hover:text-[#23238E]">
                        Lihat dokumen
                    </button>

                    <div x-show="showIdentity" x-cloak @click.self="showIdentity = false" @keydown.escape.window="showIdentity = false"
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs">
                        <div class="relative w-full max-w-lg rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-xl">
                            <div class="mb-3 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-[#23238E]">Kartu Identitas Pemesan</h3>
                                <button type="button" @click="showIdentity = false" class="rounded-lg px-2 py-1 text-xs font-semibold text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]">
                                    Tutup
                                </button>
                            </div>
                            <img src="{{ $order->identityCardUrl() }}" alt="Kartu Identitas Pemesan"
                                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                 class="max-h-[75vh] w-full rounded-xl border border-[#E2E7F5] object-contain">
                            <p class="hidden rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] p-4 text-center text-xs text-[#646B8A]">
                                Gambar identitas tidak tersedia (transaksi lama sebelum penyimpanan database aktif).
                            </p>
                        </div>
                    </div>
                </div>
            @endif
            <p class="mt-3 flex justify-between border-t border-[#E2E7F5] pt-3 text-sm font-semibold">
                <span>Total</span><span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </p>
        </div>
    </div>
</x-eventra-layout>
