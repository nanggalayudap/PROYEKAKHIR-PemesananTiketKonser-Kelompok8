<x-admin-layout :title="'Konser: ' . $concert->title">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.concerts.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Detail Konser</span>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-3">

        {{-- Info konser --}}
        <div class="lg:col-span-2 space-y-6">
            @if ($concert->banner)
                <img src="{{ asset('storage/' . $concert->banner) }}" alt="{{ $concert->title }}" class="h-56 w-full rounded-xl object-cover">
            @else
                <div class="flex h-56 items-center justify-center rounded-xl bg-[#23238E] text-2xl font-bold text-white">{{ $concert->title }}</div>
            @endif

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">{{ $concert->title }}</h1>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-[#646B8A]">Penyelenggara</dt><dd class="font-medium">{{ $concert->user->name ?? '-' }}</dd></div>
                    <div><dt class="text-[#646B8A]">Kota & Venue</dt><dd class="font-medium">{{ $concert->venue }}, {{ $concert->city }}</dd></div>
                    <div><dt class="text-[#646B8A]">Jadwal</dt><dd class="font-medium">{{ $concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                    <div><dt class="text-[#646B8A]">Line-up</dt><dd class="font-medium">{{ $concert->lineup }}</dd></div>
                </dl>
                <p class="mt-4 text-sm leading-relaxed text-[#18184A]">{{ $concert->description }}</p>
            </div>

            {{-- Ringkasan Pendapatan & Penonton --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Pendapatan Konser</p>
                    <p class="mt-1 text-xl font-extrabold text-[#23238E]">Rp {{ number_format($pendapatanKonser, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Tiket Terjual (Lunas)</p>
                    <p class="mt-1 text-xl font-extrabold text-[#23238E]">{{ $tiketTerjual }}</p>
                </div>
                <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Sudah Check-In</p>
                    <p class="mt-1 text-xl font-extrabold text-emerald-700">{{ $sudahCheckIn }}</p>
                </div>
            </div>

            {{-- Manajemen Penonton Konser Ini --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-[#23238E]">Daftar Penonton Konser</h2>
                    <a href="{{ route('admin.orders.index', ['concert_id' => $concert->id]) }}" class="text-xs font-semibold text-[#3C84D8] hover:underline">Lihat Transaksi Konser Ini</a>
                </div>

                <form method="GET" action="{{ route('admin.concerts.show', $concert) }}" class="mt-3 flex flex-wrap gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama penonton / kode tiket…"
                           class="rounded-lg border border-[#E2E7F5] px-3 py-1.5 text-xs focus:border-[#3C84D8] focus:outline-none">
                    <select name="order_status" class="rounded-lg border border-[#E2E7F5] px-3 py-1.5 text-xs focus:border-[#3C84D8] focus:outline-none">
                        <option value="">Semua Status Bayar</option>
                        <option value="paid" {{ request('order_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="pending" {{ request('order_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="expired" {{ request('order_status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                    </select>
                    <select name="checkin" class="rounded-lg border border-[#E2E7F5] px-3 py-1.5 text-xs focus:border-[#3C84D8] focus:outline-none">
                        <option value="">Semua Check-In</option>
                        <option value="yes" {{ request('checkin') === 'yes' ? 'selected' : '' }}>Sudah Check-In</option>
                        <option value="no" {{ request('checkin') === 'no' ? 'selected' : '' }}>Belum Check-In</option>
                    </select>
                    <button type="submit" class="rounded-lg bg-[#23238E] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#3C84D8]">Filter</button>
                </form>

                <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <table class="min-w-full text-xs">
                        <thead class="bg-[#F6F8FC] text-left uppercase tracking-wider text-[#646B8A]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Penonton</th>
                                <th class="px-4 py-3 font-medium">Kategori &amp; Kode</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium">Check-In</th>
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E7F5]">
                            @forelse ($daftarPenonton as $ticket)
                                <tr>
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-[#18184A]">{{ $ticket->attendee_name }}</p>
                                        <p class="text-[#646B8A]">{{ $ticket->order->user->email ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-medium">{{ $ticket->ticketType->name ?? '-' }}</p>
                                        <p class="font-mono text-[#23238E]">{{ $ticket->ticket_code }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        @include('customer.partials.status-badge', ['status' => $ticket->order->effectiveStatus()])
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($ticket->is_checked_in)
                                            <span class="rounded-full bg-[#DCFCE7] px-2 py-0.5 font-semibold text-[#15803D]">Sudah</span>
                                        @else
                                            <span class="rounded-full bg-[#F6F8FC] px-2 py-0.5 font-medium text-[#646B8A]">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('admin.orders.show', $ticket->order) }}" class="font-semibold text-[#3C84D8] hover:underline">Audit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-[#646B8A]">Belum ada penonton tercatat untuk filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $daftarPenonton->links() }}</div>
            </div>

            {{-- Kategori tiket --}}
            <div>
                <h2 class="text-base font-semibold">Kategori Tiket</h2>
                <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                                <th class="px-4 py-3 font-medium">Sisa Kuota</th>
                                <th class="px-4 py-3 font-medium">Maks / Order</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E7F5]">
                            @forelse ($concert->ticketTypes as $type)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($type->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $type->quota }}</td>
                                    <td class="px-4 py-3">{{ $type->max_per_order }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-[#646B8A]">Belum ada kategori tiket.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Panel moderasi --}}
        <aside class="h-fit space-y-5 rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm" x-data="{ showReject: false }">
            <div>
                <h2 class="font-semibold text-[#23238E]">Moderasi Konser</h2>
                <p class="mt-1 text-xs text-[#646B8A]">
                    Status saat ini:
                    @php
                        $statusBadge = match ($concert->status) {
                            'published' => 'bg-[#DCFCE7] text-[#15803D]',
                            'rejected'  => 'bg-[#FFE4E6] text-[#BE123C]',
                            'closed'    => 'bg-[#E2E7F5] text-[#18184A]',
                            default     => 'bg-[#FCE2C1] text-[#9A4D00]',
                        };
                    @endphp
                    <span class="ml-1 inline-block rounded-full px-2.5 py-0.5 font-semibold {{ $statusBadge }}">{{ $concert->status }}</span>
                </p>
                @if ($concert->status === 'rejected' && $concert->rejection_reason)
                    <div class="mt-3 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] p-3 text-xs text-[#BE123C]">
                        <p class="font-bold">Alasan Penolakan:</p>
                        <p class="mt-1">{{ $concert->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] p-3 text-xs text-[#BE123C]">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            {{-- Quick Approve --}}
            <form method="POST" action="{{ route('admin.concerts.update-status', $concert) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="published">
                <button type="submit"
                        class="w-full rounded-xl bg-[#23238E] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">
                    ✓ Setujui &amp; Tayangkan (Approve)
                </button>
            </form>

            {{-- Toggle Reject Form --}}
            <div>
                <button type="button" @click="showReject = !showReject"
                        class="w-full rounded-xl bg-[#FFE4E6] px-4 py-2 text-sm font-bold text-[#BE123C] transition hover:bg-[#BE123C] hover:text-white">
                    ✗ Tolak Konser (Reject)
                </button>

                <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.concerts.update-status', $concert) }}" class="mt-3 space-y-3 border-t border-[#E2E7F5] pt-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <div>
                        <label for="rejection_reason" class="block text-xs font-semibold text-[#18184A] mb-1">Catatan Alasan Penolakan</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                  placeholder="Jelaskan alasan penolakan agar EO dapat memperbaikinya..."
                                  class="w-full rounded-xl border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">{{ old('rejection_reason', $concert->rejection_reason) }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-[#BE123C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#9F1239]">
                        Kirim Penolakan
                    </button>
                </form>
            </div>

            {{-- Manual Status Change --}}
            <form method="POST" action="{{ route('admin.concerts.update-status', $concert) }}" class="border-t border-[#E2E7F5] pt-4 space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-medium text-[#646B8A] mb-1">Atau ubah status manual</label>
                    <select name="status" required class="w-full rounded-xl border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                        <option value="draft"     {{ $concert->status === 'draft'     ? 'selected' : '' }}>draft — Kembalikan ke draft</option>
                        <option value="published" {{ $concert->status === 'published' ? 'selected' : '' }}>published — Tayangkan</option>
                        <option value="closed"    {{ $concert->status === 'closed'    ? 'selected' : '' }}>closed — Tutup event</option>
                    </select>
                </div>
                <button type="submit" class="w-full rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-4 py-2 text-xs font-semibold text-[#18184A] hover:border-[#3C84D8]">Simpan Status</button>
            </form>
        </aside>
    </div>
</x-admin-layout>
