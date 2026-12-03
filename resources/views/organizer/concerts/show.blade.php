<x-organizer-layout :title="'Detail: ' . $concert->title">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('organizer.concerts.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Detail Konser</span>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-3">

        {{-- Info utama --}}
        <div class="lg:col-span-2 space-y-6">
            @if ($concert->banner)
                <img src="{{ asset('storage/' . $concert->banner) }}" alt="{{ $concert->title }}" class="h-56 w-full rounded-xl object-cover">
            @else
                <div class="flex h-56 items-center justify-center rounded-xl bg-[#23238E] text-2xl font-bold text-white">{{ $concert->title }}</div>
            @endif

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">{{ $concert->title }}</h1>
                @if ($concert->status === 'rejected' && $concert->rejection_reason)
                    <div class="mt-4 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] p-4 text-sm text-[#BE123C]">
                        <p class="font-bold">Konser Ditolak oleh Admin:</p>
                        <p class="mt-1">{{ $concert->rejection_reason }}</p>
                    </div>
                @endif
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-[#646B8A]">Status Moderasi</dt>
                         <dd>
                             @php $sc = match ($concert->status) { 'published' => 'bg-[#DCFCE7] text-[#15803D]', 'closed' => 'bg-[#E2E7F5] text-[#18184A]', default => 'bg-[#FCE2C1] text-[#9A4D00]' }; @endphp
                             <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sc }}">{{ $concert->status }}</span>
                         </dd>
                    </div>
                    <div><dt class="text-[#646B8A]">Line-up</dt><dd class="font-medium">{{ $concert->lineup }}</dd></div>
                    <div><dt class="text-[#646B8A]">Kota & Venue</dt><dd class="font-medium">{{ $concert->venue }}, {{ $concert->city }}</dd></div>
                    <div><dt class="text-[#646B8A]">Tanggal & Jam</dt><dd class="font-medium">{{ $concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                </dl>
                <p class="mt-4 text-sm leading-relaxed text-[#18184A]">{{ $concert->description }}</p>
            </div>

            {{-- Kategori tiket --}}
            <div>
                <h2 class="text-base font-semibold">Daftar Kategori Tiket</h2>
                <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                                <th class="px-4 py-3 font-medium">Sisa Kuota</th>
                                <th class="px-4 py-3 font-medium">Maks / Order</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E7F5]">
                            @forelse ($concert->ticketTypes as $type)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($type->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $type->quota }}</td>
                                    <td class="px-4 py-3">{{ $type->max_per_order }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-[#646B8A]">Belum ada kategori tiket.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Aksi cepat --}}
        <aside class="h-fit rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm space-y-3">
            <h2 class="font-semibold">Aksi</h2>
            <a href="{{ route('organizer.attendees.index', ['concert_id' => $concert->id]) }}"
               class="block w-full rounded-lg bg-[#E0EEFF] px-4 py-2 text-center text-sm font-semibold text-[#23238E] hover:bg-[#3C84D8] hover:text-white">Penonton &amp; Pendapatan Konser</a>
            <a href="{{ route('organizer.concerts.edit', $concert) }}"
               class="block w-full rounded-lg border border-[#E2E7F5] px-4 py-2 text-center text-sm font-medium text-[#18184A] hover:bg-[#F6F8FC]">Edit Konser</a>
            <a href="{{ route('organizer.ticket-types.index', $concert) }}"
               class="block w-full rounded-lg bg-[#23238E] px-4 py-2 text-center text-sm font-medium text-white hover:bg-[#3C84D8]">Kelola Kategori Tiket</a>
        </aside>
    </div>
</x-organizer-layout>
