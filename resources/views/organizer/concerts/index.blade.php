<x-organizer-layout title="Konser Saya">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Manajemen Konser Saya</h1>
        <a href="{{ route('organizer.concerts.create') }}" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">+ Tambah Konser Baru</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3 font-medium">Judul Konser</th>
                    <th class="px-4 py-3 font-medium">Kota & Venue</th>
                    <th class="px-4 py-3 font-medium">Tanggal Acara</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Kategori</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($daftarKonser as $concert)
                    @php
                        $statusClass = match ($concert->status) {
                            'published' => 'bg-[#DCFCE7] text-[#15803D]',
                            'closed'    => 'bg-[#E2E7F5] text-[#18184A]',
                            default     => 'bg-[#FCE2C1] text-[#9A4D00]',
                        };
                    @endphp
                    <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                        <td class="px-4 py-3 font-medium">{{ $concert->title }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->city }} — {{ $concert->venue }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->event_date->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClass }}">{{ $concert->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->ticketTypes->count() }} kategori</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('organizer.ticket-types.index', $concert) }}" class="text-[#3C84D8] hover:underline">Tiket</a>
                                <a href="{{ route('organizer.concerts.show', $concert) }}" class="text-[#646B8A] hover:underline">Detail</a>
                                <a href="{{ route('organizer.concerts.edit', $concert) }}" class="text-[#646B8A] hover:underline">Edit</a>
                                <form action="{{ route('organizer.concerts.destroy', $concert) }}" method="POST"
                                      data-confirm="Konser {{ $concert->title }} akan dihapus permanen."
                                      data-confirm-title="Hapus Konser"
                                      data-confirm-btn="Ya, Hapus"
                                      data-confirm-variant="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#BE123C] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#646B8A]">Belum ada konser yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $daftarKonser->links() }}</div>
</x-organizer-layout>
