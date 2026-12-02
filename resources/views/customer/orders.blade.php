<x-eventra-layout title="Riwayat Transaksi">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Riwayat Transaksi</h1>
        @include('customer.partials.profile-nav')
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Konser</th>
                    <th class="px-4 py-3">Tanggal pesan</th>
                    <th class="px-4 py-3">Tiket</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($orders as $order)
                    @php $status = $order->effectiveStatus(); @endphp
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $order->order_code }}</td>
                        <td class="px-4 py-3">{{ $order->concert->title }}</td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">{{ $order->tickets_count }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">@include('customer.partials.status-badge', ['status' => $status])</td>
                        <td class="space-x-3 px-4 py-3 text-right">
                            @if ($status === 'pending')
                                <a href="{{ route('orders.payment', $order) }}" class="font-medium text-[#3C84D8] hover:underline">Bayar</a>
                            @endif
                            @if ($status === 'paid')
                                <a href="{{ route('orders.eticket', $order) }}" class="font-medium text-[#3C84D8] hover:underline">E-Ticket</a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="text-[#646B8A] hover:underline">Detail</a>
                            @if ($status === 'expired')
                                <form method="POST" action="{{ route('orders.destroy', $order) }}" class="inline" onsubmit="return confirm('Hapus riwayat pesanan kedaluwarsa {{ $order->order_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-[#BE123C] hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-[#646B8A]">Kamu belum punya pesanan. <a href="{{ route('home') }}" class="text-[#3C84D8] underline">Cari konser</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-eventra-layout>
