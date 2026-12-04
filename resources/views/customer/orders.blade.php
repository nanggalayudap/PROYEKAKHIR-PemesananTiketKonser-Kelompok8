<x-eventra-layout title="Riwayat Transaksi">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Riwayat Transaksi</h1>
        @include('customer.partials.profile-nav')
    </div>

    {{-- Mobile Card List --}}
    <div class="mt-6 space-y-3 md:hidden">
        @forelse ($orders as $order)
            @php $status = $order->effectiveStatus(); @endphp
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-[#646B8A]">{{ $order->order_code }}</p>
                        <p class="mt-0.5 truncate font-bold text-[#18184A]">{{ $order->concert->title }}</p>
                    </div>
                    @include('customer.partials.status-badge', ['status' => $status])
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-[#E2E7F5] pt-3 text-xs text-[#646B8A]">
                    <span>{{ $order->created_at->format('d M Y, H:i') }} &bull; {{ $order->tickets_count }} tiket</span>
                    <span class="text-sm font-bold text-[#23238E]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @if ($status === 'pending')
                        <a href="{{ route('orders.payment', $order) }}" class="inline-flex min-h-[38px] items-center rounded-xl bg-[#23238E] px-3.5 py-1.5 text-xs font-semibold text-white">Bayar</a>
                    @endif
                    @if ($status === 'paid')
                        <a href="{{ route('orders.eticket', $order) }}" class="inline-flex min-h-[38px] items-center rounded-xl bg-[#23238E] px-3.5 py-1.5 text-xs font-semibold text-white">E-Ticket</a>
                    @endif
                    <a href="{{ route('orders.show', $order) }}" class="inline-flex min-h-[38px] items-center rounded-xl border border-[#E2E7F5] px-3.5 py-1.5 text-xs font-semibold text-[#18184A]">Detail</a>
                    @if ($status === 'expired')
                        <form method="POST" action="{{ route('orders.destroy', $order) }}" class="inline"
      data-confirm="Riwayat pesanan kedaluwarsa {{ $order->order_code }} akan dihapus permanen."
      data-confirm-title="Hapus Riwayat Pesanan"
      data-confirm-btn="Ya, Hapus"
      data-confirm-variant="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-[38px] items-center rounded-xl bg-[#FFE4E6] px-3.5 py-1.5 text-xs font-semibold text-[#BE123C]">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-[#E2E7F5] bg-white px-4 py-10 text-center text-sm text-[#646B8A]">
                Kamu belum punya pesanan. <a href="{{ route('home') }}" class="text-[#3C84D8] underline">Cari konser</a>
            </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="mt-6 hidden overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm md:block">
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
                                <form method="POST" action="{{ route('orders.destroy', $order) }}" class="inline"
      data-confirm="Riwayat pesanan kedaluwarsa {{ $order->order_code }} akan dihapus permanen."
      data-confirm-title="Hapus Riwayat Pesanan"
      data-confirm-btn="Ya, Hapus"
      data-confirm-variant="danger">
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
