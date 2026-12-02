<x-admin-layout title="Monitoring Transaksi">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Monitoring Transaksi Global</h1>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan…"
               class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
        <select name="status" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Status</option>
            <option value="pending"              {{ request('status') === 'pending'              ? 'selected' : '' }}>Pending</option>
            <option value="waiting_verification" {{ request('status') === 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="paid"                 {{ request('status') === 'paid'                 ? 'selected' : '' }}>Lunas</option>
            <option value="rejected"             {{ request('status') === 'rejected'             ? 'selected' : '' }}>Ditolak</option>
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
