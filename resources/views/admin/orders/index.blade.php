<x-admin-layout title="Monitoring Transaksi">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Monitoring Transaksi &amp; Penonton</h1>

    {{-- Ringkasan Pendapatan & Tiket --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">
                {{ $concertId ? 'Pendapatan Konser Terpilih' : 'Total Pendapatan Seluruh Konser' }}
            </p>
            <p class="mt-1 text-2xl font-extrabold text-[#23238E]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#646B8A]">Total Tiket Terjual (Lunas)</p>
            <p class="mt-1 text-2xl font-extrabold text-[#23238E]">{{ $totalTiketTerjual }}</p>
        </div>
    </div>

    {{-- Pendapatan per Konser --}}
    @if ($pendapatanPerKonser->isNotEmpty())
        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-[#23238E]">Pendapatan per Konser</h2>
                @if ($concertId)
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#3C84D8] hover:underline">Lihat Semua Konser</a>
                @endif
            </div>
            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($pendapatanPerKonser as $konser)
                    <a href="{{ route('admin.orders.index', ['concert_id' => $konser->id]) }}"
                       class="rounded-xl border p-3.5 transition {{ $concertId === $konser->id ? 'border-[#23238E] bg-[#E0EEFF]/50' : 'border-[#E2E7F5] hover:border-[#3C84D8] hover:bg-[#F6F8FC]' }}">
                        <p class="truncate text-sm font-bold text-[#18184A]">{{ $konser->title }}</p>
                        <p class="mt-1 text-lg font-extrabold text-[#23238E]">Rp {{ number_format($konser->paid_revenue ?? 0, 0, ',', '.') }}</p>
                        <p class="text-xs text-[#646B8A]">{{ $konser->paid_orders_count }} transaksi lunas</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama penonton, atau email…"
               class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
        <select name="concert_id" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Konser</option>
            @foreach ($daftarKonser as $konser)
                <option value="{{ $konser->id }}" {{ (int) request('concert_id') === $konser->id ? 'selected' : '' }}>
                    {{ $konser->title }}
                </option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid"    {{ request('status') === 'paid'    ? 'selected' : '' }}>Lunas</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <button type="submit" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-[#E2E7F5] px-4 py-2 text-sm text-[#646B8A] hover:bg-[#F6F8FC]">Reset</a>
    </form>

    <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3 font-medium">Kode Pesanan</th>
                    <th class="px-4 py-3 font-medium">Customer</th>
                    <th class="px-4 py-3 font-medium">Konser</th>
                    <th class="px-4 py-3 font-medium">Total</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Waktu Pesan</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($daftarPesanan as $order)
                    @php
                        $statusMap = [
                            'pending'              => ['Menunggu', 'bg-[#FCE2C1] text-[#9A4D00]'],
                            'waiting_verification' => ['Verifikasi', 'bg-[#E0EEFF] text-[#23238E]'],
                            'paid'                 => ['Lunas', 'bg-[#DCFCE7] text-[#15803D]'],
                            'rejected'             => ['Ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
                        ];
                        [$label, $class] = $statusMap[$order->status] ?? [$order->status, 'bg-[#E2E7F5] text-[#18184A]'];
                    @endphp
                    <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                        <td class="px-4 py-3 font-mono font-medium">{{ $order->order_code }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $order->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $order->concert->title ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">{{ $label }}</span>
                        </td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-[#3C84D8] hover:underline">Detail Audit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-[#646B8A]">Belum ada transaksi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $daftarPesanan->withQueryString()->links() }}</div>
</x-admin-layout>
