<x-admin-layout title="Moderasi Konser">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Moderasi & Kurasi Konser</h1>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.concerts.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau kota…"
               class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
        <select name="status" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Status</option>
            <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
            <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Rejected</option>
            <option value="closed"    {{ request('status') === 'closed'    ? 'selected' : '' }}>Closed</option>
        </select>
        <button type="submit" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Filter</button>
        <a href="{{ route('admin.concerts.index') }}" class="rounded-lg border border-[#E2E7F5] px-4 py-2 text-sm text-[#646B8A] hover:bg-[#F6F8FC]">Reset</a>
    </form>

    <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3 font-medium">Judul Konser</th>
                    <th class="px-4 py-3 font-medium">Organizer</th>
                    <th class="px-4 py-3 font-medium">Kota & Venue</th>
                    <th class="px-4 py-3 font-medium">Tanggal Acara</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($daftarKonser as $concert)
                    @php
                        $statusClass = match ($concert->status) {
                            'published' => 'bg-[#DCFCE7] text-[#15803D]',
                            'rejected'  => 'bg-[#FFE4E6] text-[#BE123C]',
                            'closed'    => 'bg-[#E2E7F5] text-[#18184A]',
                            default     => 'bg-[#FCE2C1] text-[#9A4D00]',
                        };
                    @endphp
                    <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                        <td class="px-4 py-3 font-medium">{{ $concert->title }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->city }} — {{ $concert->venue }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $concert->event_date->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClass }}">{{ $concert->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.concerts.show', $concert) }}" class="text-[#3C84D8] hover:underline">Detail & Moderasi</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#646B8A]">Belum ada data konser.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $daftarKonser->withQueryString()->links() }}</div>
</x-admin-layout>
