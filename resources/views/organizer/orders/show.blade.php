<x-organizer-layout :title="'Verifikasi Pesanan ' . $order->order_code">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('organizer.orders.index') }}" class="text-sm text-[#3C84D8] hover:underline">&larr; Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Detail Verifikasi Pesanan</span>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight font-mono">{{ $order->order_code }}</h1>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- Detail & tiket --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <h2 class="font-semibold mb-3">Informasi Pesanan</h2>
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-[#646B8A]">Pembeli</dt><dd class="font-medium">{{ $order->user->name ?? '-' }}</dd></div>
                    <div><dt class="text-[#646B8A]">Email</dt><dd class="font-medium">{{ $order->user->email ?? '-' }}</dd></div>
                    <div><dt class="text-[#646B8A]">Konser</dt><dd class="font-medium">{{ $order->concert->title ?? '-' }}</dd></div>
                    <div>
                        <dt class="text-[#646B8A]">Status Saat Ini</dt>
                        <dd>
                            @php
                                $statusMap = [
                                    'pending'              => ['Menunggu', 'bg-[#FCE2C1] text-[#9A4D00]'],
                                    'waiting_verification' => ['Menunggu Verifikasi', 'bg-[#E0EEFF] text-[#23238E]'],
                                    'paid'                 => ['Lunas', 'bg-[#DCFCE7] text-[#15803D]'],
                                    'rejected'             => ['Ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
                                ];
                                [$label, $class] = $statusMap[$order->status] ?? [$order->status, 'bg-[#E2E7F5] text-[#18184A]'];
                            @endphp
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">{{ $label }}</span>
                        </dd>
                    </div>
                    <div class="sm:col-span-2"><dt class="text-[#646B8A]">Total Tagihan</dt><dd class="text-lg font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd></div>
                </dl>
            </div>

            {{-- Tiket --}}
            <div>
                <h2 class="font-semibold mb-3">Rincian Tiket Dipesan</h2>
                <div class="overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kode Tiket</th>
                                <th class="px-4 py-3 font-medium">Nama Pemegang</th>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E7F5]">
                            @foreach ($order->tickets as $ticket)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $ticket->ticket_code }}</td>
                                    <td class="px-4 py-3">{{ $ticket->attendee_name }}</td>
                                    <td class="px-4 py-3">{{ $ticket->ticketType->name ?? '-' }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($ticket->ticketType->price ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bukti & identitas & tindakan --}}
        <aside class="space-y-5">
            @if ($order->payment_proof)
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                    <h2 class="font-semibold mb-3 text-[#23238E]">Bukti Pembayaran</h2>
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="w-full rounded-xl border border-[#E2E7F5] object-contain">
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-[#E2E7F5] bg-[#F6F8FC] p-5 text-center text-sm text-[#646B8A]">
                    Pembeli belum mengunggah bukti pembayaran.
                </div>
            @endif

            @if ($order->identity_card)
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                    <h2 class="font-semibold mb-3 text-[#23238E]">Foto Identitas Pembeli</h2>
                    <img src="{{ asset('storage/' . $order->identity_card) }}" alt="Identitas Pembeli" class="w-full rounded-xl border border-[#E2E7F5] object-contain">
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-[#E2E7F5] bg-[#F6F8FC] p-5 text-center text-sm text-[#646B8A]">
                    Foto identitas pembeli belum tersedia.
                </div>
            @endif

            @if ($order->status === 'waiting_verification')
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm space-y-3">
                    <h2 class="font-semibold">Tindakan Verifikasi</h2>
                    <form method="POST" action="{{ route('organizer.orders.verify', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" onclick="return confirm('Konfirmasi pembayaran ini menjadi PAID?')"
                                class="w-full rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">
                            ✓ Konfirmasi Pembayaran (Approve)
                        </button>
                    </form>
                    <form method="POST" action="{{ route('organizer.orders.verify', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" onclick="return confirm('Tolak pembayaran ini dan kembalikan kuota tiket?')"
                                class="w-full rounded-xl bg-[#FFE4E6] px-4 py-2 text-sm font-bold text-[#BE123C] transition hover:bg-[#BE123C] hover:text-white">
                            ✗ Tolak & Kembalikan Kuota
                        </button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
</x-organizer-layout>
