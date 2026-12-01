<x-eventra-layout title="Tiket Saya">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Tiket Saya</h1>

    <div class="mt-6 grid gap-5 sm:grid-cols-2">
        @forelse ($tickets as $ticket)
            <article class="overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md">
                <div class="bg-[#23238E] px-4 py-2.5 text-white">
                    <p class="font-semibold">{{ $ticket->order->concert->title }}</p>
                    <p class="text-xs text-[#E0EEFF]">{{ $ticket->ticketType->name }}</p>
                </div>
                <div class="flex items-center justify-between gap-4 p-4 text-sm">
                    <div class="space-y-1">
                        <p class="font-medium text-[#18184A]">{{ $ticket->attendee_name }}</p>
                        <p class="text-[#646B8A]">{{ $ticket->order->concert->event_date->format('d M Y, H:i') }}</p>
                        <a href="{{ route('orders.eticket', $ticket->order) }}" class="mt-2 inline-block font-semibold text-[#3C84D8] hover:text-[#23238E] hover:underline">Lihat / Unduh Tiket &rarr;</a>
                    </div>
                    @if ($ticket->order->status === 'paid')
                        <div class="flex shrink-0 flex-col items-center border-l-2 border-dashed border-[#E2E7F5] pl-4">
                            <img
                                src="https://quickchart.io/qr?text={{ urlencode($ticket->ticket_code) }}&dark=23238E&light=FFFFFF&margin=2&size=240"
                                onerror="this.onerror=null; this.src='https://api.qrserver.com/v1/create-qr-code/?size=240x240&color=23238E&bgcolor=FFFFFF&data={{ urlencode($ticket->ticket_code) }}';"
                                alt="QR {{ $ticket->ticket_code }}"
                                class="h-24 w-24 rounded-xl border border-[#E2E7F5] bg-white p-1"
                            >
                            <p class="mt-1.5 font-mono text-xs font-bold tracking-wider text-[#23238E]">{{ $ticket->ticket_code }}</p>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-[#E2E7F5] p-8 text-center text-[#646B8A]">Belum ada tiket. Tiket muncul di sini setelah pembayaran disetujui.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $tickets->links() }}</div>
</x-eventra-layout>
