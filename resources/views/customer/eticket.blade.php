<x-eventra-layout title="E-Ticket">
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between print:hidden">
            <a href="{{ route('orders.show', $order) }}" class="text-sm text-[#3C84D8] hover:underline">&larr; Detail pesanan</a>
            <button onclick="window.print()" class="rounded bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Cetak / simpan PDF</button>
        </div>

        <div class="mt-6 space-y-6">
            @foreach ($order->tickets as $ticket)
                <article class="break-inside-avoid overflow-hidden rounded-lg border border-[#E2E7F5] bg-white">
                    <div class="bg-[#23238E] px-5 py-3 text-white">
                        <p class="text-lg font-semibold">{{ $order->concert->title }}</p>
                        <p class="text-sm">{{ $ticket->ticketType->name }}</p>
                    </div>
                    <div class="flex items-center justify-between gap-4 p-5">
                        <dl class="space-y-2 text-sm">
                            <div><dt class="text-[#646B8A]">Pemegang tiket</dt><dd class="font-medium">{{ $ticket->attendee_name }}</dd></div>
                            <div><dt class="text-[#646B8A]">Jadwal</dt><dd class="font-medium">{{ $order->concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                            <div><dt class="text-[#646B8A]">Lokasi</dt><dd class="font-medium">{{ $order->concert->venue }}, {{ $order->concert->city }}</dd></div>
                            <div><dt class="text-[#646B8A]">Kode tiket</dt><dd class="font-mono font-semibold">{{ $ticket->ticket_code }}</dd></div>
                            @if ($ticket->is_checked_in)
                                <div class="font-medium text-[#BE123C]">Sudah digunakan ({{ $ticket->checked_in_at?->format('d M Y, H:i') }})</div>
                            @endif
                        </dl>
                        <div class="shrink-0">
                            @if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class))
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(130)->generate($ticket->ticket_code) !!}
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-eventra-layout>
