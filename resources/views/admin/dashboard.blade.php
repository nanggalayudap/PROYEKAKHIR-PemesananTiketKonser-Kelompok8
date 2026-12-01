<x-admin-layout title="Dashboard">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Dashboard Statistik Global</h1>
    <p class="mt-1 text-sm text-[#646B8A]">Ringkasan kondisi platform Eventra secara keseluruhan.</p>

    {{-- Stat cards --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Total Pengguna</p>
            <p class="mt-1 text-3xl font-bold text-[#23238E]">{{ $totalPengguna }}</p>
            <p class="mt-2 text-xs text-[#646B8A]">
                Admin {{ $penggunaPerRole['admin'] }} &middot;
                EO {{ $penggunaPerRole['organizer'] }} &middot;
                Customer {{ $penggunaPerRole['customer'] }} &middot;
                Scanner {{ $penggunaPerRole['scanner'] }}
            </p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Konser Tayang (Published)</p>
            <p class="mt-1 text-3xl font-bold text-[#23238E]">{{ $konserAktif }}</p>
            <p class="mt-2 text-xs text-[#646B8A]">
                Draft {{ $konserPerStatus['draft'] }} &middot;
                Ditolak {{ $konserPerStatus['rejected'] }} &middot;
                Ditutup {{ $konserPerStatus['closed'] }}
            </p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Transaksi Lunas &amp; Tiket</p>
            <p class="mt-1 text-3xl font-bold text-[#23238E]">{{ $transaksiSukses }} <span class="text-sm font-normal text-[#646B8A]">({{ $tiketTerjual }} tiket)</span></p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-sm text-[#646B8A]">Total Pendapatan Platform</p>
            <p class="mt-1 text-2xl font-bold text-[#23238E]">Rp {{ number_format($perputaranDana, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-10 grid gap-8 xl:grid-cols-2">

        {{-- Konser menunggu moderasi --}}
        <section>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#23238E]">Konser Menunggu Moderasi</h2>
                <a href="{{ route('admin.concerts.index', ['status' => 'draft']) }}" class="text-sm text-[#3C84D8] hover:underline">Lihat semua</a>
            </div>
            <div class="mt-3 overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                @forelse ($konserMenungguModerasi as $konser)
                    <div class="flex items-center justify-between gap-4 border-b border-[#E2E7F5] px-4 py-3 last:border-b-0">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-sm">{{ $konser->title }}</p>
                            <p class="text-xs text-[#646B8A]">{{ $konser->user->name ?? '-' }} &middot; {{ $konser->city }}</p>
                        </div>
                        <a href="{{ route('admin.concerts.show', $konser) }}" class="shrink-0 rounded-xl bg-[#23238E] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#3C84D8]">Tinjau</a>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-[#646B8A]">Tidak ada konser yang menunggu moderasi.</p>
                @endforelse
            </div>
        </section>

        {{-- Transaksi terbaru --}}
        <section>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#23238E]">Transaksi Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-[#3C84D8] hover:underline">Lihat semua</a>
            </div>
            <div class="mt-3 overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
                @forelse ($transaksiTerbaru as $order)
                    @php
                        $statusMap = [
                            'pending'              => ['Menunggu', 'bg-[#FCE2C1] text-[#9A4D00]'],
                            'waiting_verification' => ['Verifikasi', 'bg-[#E0EEFF] text-[#23238E]'],
                            'paid'                 => ['Lunas', 'bg-[#DCFCE7] text-[#15803D]'],
                            'rejected'             => ['Ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
                        ];
                        [$label, $class] = $statusMap[$order->status] ?? [$order->status, 'bg-[#E2E7F5] text-[#18184A]'];
                    @endphp
                    <div class="flex items-center justify-between gap-4 border-b border-[#E2E7F5] px-4 py-3 last:border-b-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $order->order_code }}</p>
                            <p class="text-xs text-[#646B8A]">{{ $order->user->name ?? '-' }} &middot; {{ $order->concert->title ?? '-' }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">{{ $label }}</span>
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-[#3C84D8] hover:underline">Detail</a>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-[#646B8A]">Belum ada data transaksi.</p>
                @endforelse
            </div>
        </section>

    </div>
</x-admin-layout>
