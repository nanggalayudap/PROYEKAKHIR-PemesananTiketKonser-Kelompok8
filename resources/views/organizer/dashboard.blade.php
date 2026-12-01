<x-organizer-layout title="Dashboard">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Dashboard Event Organizer</h1>
    <p class="mt-1 text-sm text-[#646B8A]">Selamat datang, {{ Auth::user()->name }}.</p>

    {{-- Stat cards --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Event Aktif (Published)</p>
            <p class="mt-1 text-3xl font-bold text-[#23238E]">{{ $eventAktif }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Total Tiket Terjual</p>
            <p class="mt-1 text-3xl font-bold text-[#23238E]">{{ $tiketTerjual }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Total Pendapatan</p>
            <p class="mt-1 text-2xl font-bold text-[#23238E]">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('organizer.orders.index', ['status' => 'waiting_verification']) }}"
           class="rounded-2xl border border-[#FCE2C1] bg-[#FCE2C1]/50 p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:shadow-md hover:border-[#F5A4E3]">
            <p class="text-sm text-[#9A4D00]">Menunggu Verifikasi</p>
            <p class="mt-1 text-3xl font-bold text-[#9A4D00]">{{ $menungguVerifikasi }}</p>
        </a>
    </div>

    {{-- Daftar konser --}}
    <div class="mt-10">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#23238E]">Konser & Sisa Kuota</h2>
            <a href="{{ route('organizer.concerts.create') }}" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">+ Buat Konser Baru</a>
        </div>

        <div class="mt-4 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Judul Konser</th>
                        <th class="px-4 py-3 font-medium">Kota & Venue</th>
                        <th class="px-4 py-3 font-medium">Tanggal Acara</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Kategori & Sisa Kuota</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($daftarKonser as $konser)
                        @php
                            $statusClass = match ($konser->status) {
                                'published' => 'bg-[#DCFCE7] text-[#15803D]',
                                'closed'    => 'bg-[#E2E7F5] text-[#18184A]',
                                default     => 'bg-[#FCE2C1] text-[#9A4D00]',
                            };
                        @endphp
                        <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3 font-medium">{{ $konser->title }}</td>
                            <td class="px-4 py-3 text-[#646B8A]">{{ $konser->city }} — {{ $konser->venue }}</td>
                            <td class="px-4 py-3 text-[#646B8A]">{{ $konser->event_date->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClass }}">{{ $konser->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-[#646B8A]">
                                @forelse ($konser->ticketTypes as $type)
                                    <div>{{ $type->name }}: <span class="font-medium">{{ $type->quota }} sisa</span> (Rp {{ number_format($type->price, 0, ',', '.') }})</div>
                                @empty
                                    <em class="text-[#646B8A]">Belum ada kategori tiket</em>
                                @endforelse
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('organizer.ticket-types.index', $konser) }}" class="text-[#3C84D8] hover:underline">Atur Tiket</a>
                                    <a href="{{ route('organizer.concerts.show', $konser) }}" class="text-[#646B8A] hover:underline">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-[#646B8A]">Anda belum membuat konser. <a href="{{ route('organizer.concerts.create') }}" class="text-[#3C84D8] underline">Buat sekarang</a></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-organizer-layout>
