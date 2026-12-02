<x-organizer-layout title="Check-In Gate">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Validasi Check-In Gate</h1>
    <p class="mt-1 text-sm text-[#646B8A]">Masukkan atau pindai kode tiket penonton untuk validasi masuk (anti-duplikasi).</p>

    {{-- Form Check-In --}}
    <div class="mt-6 max-w-xl rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
        <form method="POST" action="{{ route('organizer.checkin.store') }}" class="flex flex-col gap-3 sm:flex-row">
            @csrf
            <input type="text" name="ticket_code" placeholder="Contoh: TIX-2026-8A9X" autofocus required
                   class="flex-1 rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm font-mono focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <button type="submit" class="rounded-lg bg-[#23238E] px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">
                Validasi Masuk
            </button>
        </form>
    </div>

    {{-- Riwayat Check-In --}}
    <div class="mt-8">
        <h2 class="text-lg font-bold text-[#23238E]">Riwayat Check-In Terbaru</h2>
        <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode Tiket</th>
                        <th class="px-4 py-3 font-medium">Nama Penonton</th>
                        <th class="px-4 py-3 font-medium">Konser</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Waktu Check-In</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($riwayatCheckIn as $ticket)
                        <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3 font-mono text-xs font-medium">{{ $ticket->ticket_code }}</td>
                            <td class="px-4 py-3 font-medium">{{ $ticket->attendee_name }}</td>
                            <td class="px-4 py-3 text-[#646B8A]">{{ $ticket->order->concert->title ?? '-' }}</td>
                            <td class="px-4 py-3 text-[#646B8A]">{{ $ticket->ticketType->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-[#646B8A]">{{ $ticket->checked_in_at ? $ticket->checked_in_at->format('d M Y, H:i:s') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-[#646B8A]">Belum ada penonton yang melakukan check-in.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-organizer-layout>
