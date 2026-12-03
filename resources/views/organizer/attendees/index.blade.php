<x-organizer-layout title="Penonton & Pendapatan">
    <div x-data="{
        showIdentity: false,
        identityUrl: '',
        identityError: false,
        attendeeLabel: '',
        openIdentity(url, label) {
            this.identityUrl = url || '';
            this.identityError = false;
            this.attendeeLabel = label || 'Penonton';
            this.showIdentity = true;
        }
    }">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Penonton &amp; Pendapatan per Konser</h1>
                <p class="mt-1 text-sm text-[#646B8A]">Pantau pendapatan per konser, kelola daftar penonton, cek status check-in, dan lihat dokumen identitas pembeli.</p>
            </div>
        </div>

        {{-- Ringkasan Statistik --}}
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">
                    {{ $selectedConcert ? 'Pendapatan Konser Terpilih' : 'Total Pendapatan Seluruh Konser' }}
                </p>
                <p class="mt-1 text-2xl font-extrabold text-[#23238E]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Tiket Terjual (Lunas)</p>
                <p class="mt-1 text-2xl font-extrabold text-[#23238E]">{{ $tiketTerjual }}</p>
            </div>
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Sudah Check-In</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-700">{{ $sudahCheckIn }}</p>
            </div>
        </div>

        {{-- Pendapatan per Konser --}}
        @if ($pendapatanPerKonser->isNotEmpty())
            <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-[#23238E]">Pendapatan per Konser</h2>
                    @if ($selectedConcert)
                        <a href="{{ route('organizer.attendees.index') }}" class="text-xs font-semibold text-[#3C84D8] hover:underline">Tampilkan Semua Konser</a>
                    @endif
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pendapatanPerKonser as $konser)
                        <a href="{{ route('organizer.attendees.index', ['concert_id' => $konser->id]) }}"
                           class="rounded-xl border p-3.5 transition {{ $selectedConcert?->id === $konser->id ? 'border-[#23238E] bg-[#E0EEFF]/50' : 'border-[#E2E7F5] hover:border-[#3C84D8] hover:bg-[#F6F8FC]' }}">
                            <p class="truncate text-sm font-bold text-[#18184A]">{{ $konser->title }}</p>
                            <p class="mt-1 text-lg font-extrabold text-[#23238E]">Rp {{ number_format($konser->paid_revenue ?? 0, 0, ',', '.') }}</p>
                            <p class="text-xs text-[#646B8A]">{{ $konser->paid_orders_count }} transaksi lunas</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Filter Penonton --}}
        <form method="GET" action="{{ route('organizer.attendees.index') }}" class="mt-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama penonton, kode tiket, atau email…"
                   class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <select name="concert_id" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                <option value="">Semua Konser</option>
                @foreach ($daftarKonser as $konser)
                    <option value="{{ $konser->id }}" {{ (int) request('concert_id') === $konser->id ? 'selected' : '' }}>
                        {{ $konser->title }}
                    </option>
                @endforeach
            </select>
            <select name="order_status" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                <option value="">Semua Status Bayar</option>
                <option value="paid" {{ request('order_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                <option value="pending" {{ request('order_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="expired" {{ request('order_status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            </select>
            <select name="checkin" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                <option value="">Semua Status Check-In</option>
                <option value="yes" {{ request('checkin') === 'yes' ? 'selected' : '' }}>Sudah Check-In</option>
                <option value="no" {{ request('checkin') === 'no' ? 'selected' : '' }}>Belum Check-In</option>
            </select>
            <button type="submit" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3C84D8]">Filter</button>
            <a href="{{ route('organizer.attendees.index') }}" class="rounded-lg border border-[#E2E7F5] px-4 py-2 text-sm text-[#646B8A] hover:bg-[#F6F8FC]">Reset</a>
        </form>

        {{-- Tabel Manajemen Penonton --}}
        <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Penonton &amp; Akun</th>
                        <th class="px-4 py-3 font-medium">Konser &amp; Kategori</th>
                        <th class="px-4 py-3 font-medium">Kode Tiket</th>
                        <th class="px-4 py-3 font-medium">Status Bayar</th>
                        <th class="px-4 py-3 font-medium">Check-In</th>
                        <th class="px-4 py-3 font-medium text-right">Identitas &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($daftarPenonton as $ticket)
                        @php
                            $orderStatus = $ticket->order->effectiveStatus();
                            $identityUrl = $ticket->order->identityCardUrl();
                        @endphp
                        <tr class="transition-colors hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#18184A]">{{ $ticket->attendee_name }}</p>
                                <p class="text-xs text-[#646B8A]">{{ $ticket->order->user->name ?? '-' }} &middot; {{ $ticket->order->user->email ?? '-' }}</p>
                                @if ($ticket->order->user?->whatsapp || $ticket->order->user?->identity_number)
                                    <p class="mt-0.5 text-[11px] text-[#646B8A]">
                                        @if ($ticket->order->user?->whatsapp)
                                            WA: {{ $ticket->order->user->whatsapp }}
                                        @endif
                                        @if ($ticket->order->user?->whatsapp && $ticket->order->user?->identity_number)
                                            &middot;
                                        @endif
                                        @if ($ticket->order->user?->identity_number)
                                            {{ $ticket->order->user->identity_type ?? 'ID' }}: {{ $ticket->order->user->identity_number }}
                                        @endif
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-[#18184A]">{{ $ticket->order->concert->title ?? '-' }}</p>
                                <p class="text-xs text-[#646B8A]">{{ $ticket->ticketType->name ?? '-' }} &middot; {{ $ticket->order->order_code }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs font-bold text-[#23238E]">{{ $ticket->ticket_code }}</td>
                            <td class="px-4 py-3">
                                @include('customer.partials.status-badge', ['status' => $orderStatus])
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($ticket->is_checked_in)
                                    <span class="rounded-full bg-[#DCFCE7] px-2.5 py-0.5 font-semibold text-[#15803D]">Sudah</span>
                                    <p class="mt-0.5 text-[11px] text-[#646B8A]">{{ $ticket->checked_in_at?->timezone('Asia/Jakarta')->format('d M, H:i') }} WIB</p>
                                @else
                                    <span class="rounded-full bg-[#F6F8FC] px-2.5 py-0.5 font-medium text-[#646B8A]">Belum</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    @if ($identityUrl)
                                        <button
                                            type="button"
                                            data-identity-url="{{ $identityUrl }}"
                                            data-identity-label="{{ $ticket->attendee_name }} ({{ $ticket->ticket_code }})"
                                            @click="openIdentity($el.dataset.identityUrl, $el.dataset.identityLabel)"
                                            class="rounded-lg border border-[#E2E7F5] bg-[#F6F8FC] px-2.5 py-1 text-xs font-semibold text-[#23238E] hover:border-[#3C84D8] hover:bg-[#E0EEFF]"
                                        >
                                            Lihat Identitas
                                        </button>
                                    @else
                                        <span class="text-xs text-[#646B8A]">Belum ada identitas</span>
                                    @endif

                                    @if ($orderStatus === 'paid' && ! $ticket->is_checked_in)
                                        <form method="POST" action="{{ route('organizer.checkin.store') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="ticket_code" value="{{ $ticket->ticket_code }}">
                                            <button type="submit" class="rounded-lg bg-[#23238E] px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#3C84D8]">
                                                Check-In
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-[#646B8A]">Belum ada data penonton untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $daftarPenonton->links() }}</div>

        {{-- Modal Preview Identitas Penonton --}}
        <div x-show="showIdentity" x-cloak @click.self="showIdentity = false" @keydown.escape.window="showIdentity = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-lg rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-xl">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#23238E]">Kartu Identitas Penonton</h3>
                        <p class="text-xs text-[#646B8A]" x-text="attendeeLabel"></p>
                    </div>
                    <button type="button" @click="showIdentity = false" class="rounded-lg px-2.5 py-1 text-xs font-semibold text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]">
                        Tutup
                    </button>
                </div>
                <img
                    x-show="!identityError"
                    :src="identityUrl"
                    x-on:error="identityError = true"
                    alt="Kartu Identitas Penonton"
                    class="max-h-[75vh] w-full rounded-xl border border-[#E2E7F5] object-contain"
                >
                <p x-show="identityError" x-cloak class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] p-4 text-center text-xs text-[#646B8A]">
                    Gambar identitas tidak tersedia (transaksi lama sebelum penyimpanan database aktif).
                </p>
            </div>
        </div>
    </div>
</x-organizer-layout>
