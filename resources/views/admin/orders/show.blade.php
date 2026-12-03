<x-admin-layout :title="'Audit Pesanan ' . $order->order_code">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Detail Audit Pesanan</span>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight font-mono">{{ $order->order_code }}</h1>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- Detail pesanan --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <h2 class="font-semibold mb-3">Informasi Pesanan</h2>
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-[#646B8A]">Pembeli</dt><dd class="font-medium">{{ $order->user->name ?? '-' }}</dd></div>
                    <div><dt class="text-[#646B8A]">Email</dt><dd class="font-medium">{{ $order->user->email ?? '-' }}</dd></div>
                    <div><dt class="text-[#646B8A]">Konser</dt><dd class="font-medium">{{ $order->concert->title ?? '-' }}</dd></div>
                    <div>
                        <dt class="text-[#646B8A]">Status</dt>
                        <dd>
                            @php
                                $statusMap = [
                                    'pending'              => ['Menunggu', 'bg-[#FCE2C1] text-[#9A4D00]'],
                                    'waiting_verification' => ['Verifikasi', 'bg-[#E0EEFF] text-[#23238E]'],
                                    'paid'                 => ['Lunas', 'bg-[#DCFCE7] text-[#15803D]'],
                                    'rejected'             => ['Ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
                                ];
                                [$label, $class] = $statusMap[$order->status] ?? [$order->status, 'bg-[#E2E7F5] text-[#18184A]'];
                            @endphp
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">{{ $label }}</span>
                        </dd>
                    </div>
                    <div><dt class="text-[#646B8A]">Total Tagihan</dt><dd class="font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd></div>
                </dl>
            </div>

            {{-- Tiket --}}
            <div>
                <h2 class="font-semibold mb-3">Rincian Tiket Diterbitkan</h2>
                <div class="overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kode Tiket</th>
                                <th class="px-4 py-3 font-medium">Nama Pemegang</th>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                                <th class="px-4 py-3 font-medium">Status Check-In</th>
                                <th class="px-4 py-3 font-medium">Waktu Check-In</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E7F5]">
                            @forelse ($order->tickets as $ticket)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $ticket->ticket_code }}</td>
                                    <td class="px-4 py-3">{{ $ticket->attendee_name }}</td>
                                    <td class="px-4 py-3">{{ $ticket->ticketType->name ?? '-' }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($ticket->ticketType->price ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($ticket->is_checked_in)
                                            <span class="inline-block rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">Sudah Check-In</span>
                                        @else
                                            <span class="inline-block rounded-full bg-[#F6F8FC] px-2.5 py-0.5 text-xs font-medium text-[#646B8A]">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-[#646B8A]">{{ $ticket->checked_in_at ? $ticket->checked_in_at->format('d M Y, H:i') : '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-6 text-center text-[#646B8A]">Belum ada tiket diterbitkan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bukti pembayaran & identitas --}}
        @if ($order->payment_proof || $order->identity_card)
            <aside class="space-y-5">
                @if ($order->payment_proof)
                    <div class="h-fit rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                        <h2 class="font-semibold mb-3">Bukti Pembayaran</h2>
                        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" class="w-full rounded-lg border border-[#E2E7F5] object-contain">
                    </div>
                @endif
                @if ($order->identityCardUrl())
                    <div class="h-fit rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                        <h2 class="font-semibold mb-3">Identitas Pembeli</h2>
                        <img src="{{ $order->identityCardUrl() }}" alt="Identitas Pembeli"
                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                             class="w-full rounded-lg border border-[#E2E7F5] object-contain">
                        <p class="hidden rounded-lg border border-[#E2E7F5] bg-[#F6F8FC] p-3 text-center text-xs text-[#646B8A]">
                            Gambar identitas tidak tersedia (transaksi lama).
                        </p>
                    </div>
                @endif
            </aside>
        @endif
    </div>
</x-admin-layout>
