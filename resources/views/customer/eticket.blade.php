<x-eventra-layout title="E-Ticket">
    <div class="w-full">
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('orders.show', $order) }}" class="text-sm font-medium text-[#3C84D8] hover:underline">Detail pesanan</a>
            <button onclick="window.print()" class="rounded-xl bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Cetak / simpan PDF</button>
        </div>

        <div class="mt-6 space-y-6">
            @foreach ($order->tickets as $ticket)
                <article class="break-inside-avoid overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <div class="bg-[#23238E] px-5 py-3.5 text-white">
                        <p class="text-lg font-semibold">{{ $order->concert->title }}</p>
                        <p class="text-sm text-[#E0EEFF]">{{ $ticket->ticketType->name }}</p>
                    </div>
                    <div class="flex flex-col items-start justify-between gap-5 p-5 sm:flex-row sm:items-center">
                        <dl class="space-y-2 text-sm">
                            <div><dt class="text-[#646B8A]">Pemegang tiket</dt><dd class="font-medium">{{ $ticket->attendee_name }}</dd></div>
                            <div><dt class="text-[#646B8A]">Jadwal</dt><dd class="font-medium">{{ $order->concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                            <div><dt class="text-[#646B8A]">Lokasi</dt><dd class="font-medium">{{ $order->concert->venue }}, {{ $order->concert->city }}</dd></div>
                            @if ($ticket->is_checked_in)
                                <div class="inline-block rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-xs font-semibold text-[#BE123C]">
                                    Sudah Check-In ({{ $ticket->checked_in_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB)
                                </div>
                            @else
                                <div class="inline-block rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-xs font-semibold text-[#15803D]">
                                    Belum Digunakan
                                </div>
                            @endif
                        </dl>

                        @if ($order->status === 'paid')
                            <div class="flex shrink-0 flex-col items-center border-t-2 border-dashed border-[#E2E7F5] pt-4 sm:border-l-2 sm:border-t-0 sm:pl-5 sm:pt-0">
                                <img
                                    src="https://quickchart.io/qr?text={{ urlencode($ticket->ticket_code) }}&dark=23238E&light=FFFFFF&margin=2&size=240"
                                    onerror="this.onerror=null; this.src='https://api.qrserver.com/v1/create-qr-code/?size=240x240&color=23238E&bgcolor=FFFFFF&data={{ urlencode($ticket->ticket_code) }}';"
                                    alt="QR E-Ticket {{ $ticket->ticket_code }}"
                                    class="h-36 w-36 rounded-xl border border-[#E2E7F5] bg-white p-1.5"
                                >
                                <p class="mt-2 font-mono text-sm font-bold tracking-wider text-[#23238E]">{{ $ticket->ticket_code }}</p>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-eventra-layout>
