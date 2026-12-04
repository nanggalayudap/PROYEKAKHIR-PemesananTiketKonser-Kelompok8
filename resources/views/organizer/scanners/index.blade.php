<x-organizer-layout title="Manajemen Scanner">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#18184A]">Manajemen Scanner</h1>
            <p class="mt-1 text-sm text-[#646B8A]">Kelola petugas pemindai tiket, kode akses login, dan pantau riwayat validasi di gate.</p>
        </div>
        <a href="{{ route('scanner.login') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-[#E2E7F5] bg-white px-3.5 py-2 text-xs font-semibold text-[#18184A] hover:bg-[#F6F8FC]">
            Halaman Login Scanner
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] p-4 text-sm text-[#BE123C]">
            <p class="font-semibold">Periksa kembali input Anda:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-[#646B8A]">Scanner Aktif</p>
            <p class="mt-2 text-3xl font-bold text-[#23238E]">{{ $stats['active_scanners'] }} <span class="text-sm font-normal text-[#646B8A]">/ {{ $stats['total_scanners'] }}</span></p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-[#646B8A]">Kode Akses Aktif</p>
            <p class="mt-2 text-3xl font-bold text-[#18184A]">{{ $stats['active_codes'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-[#646B8A]">Tiket Telah Digunakan</p>
            <p class="mt-2 text-3xl font-bold text-[#18184A]">{{ $stats['used_tickets'] }} <span class="text-sm font-normal text-[#646B8A]">/ {{ $stats['total_paid_tickets'] }}</span></p>
        </div>
    </div>

    {{-- Form Tambah Akun Scanner & Form Buat Kode Akses --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Tambah Akun Scanner --}}
        <section class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-[#18184A]">Tambah Akun Scanner</h2>
            <p class="mt-1 text-xs text-[#646B8A]">Petugas Scanner login menggunakan akun ini dan kode akses dari Anda.</p>

            <form method="POST" action="{{ route('organizer.scanners.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="scanner_name" class="block text-xs font-medium text-[#18184A]">Nama Petugas</label>
                        <input id="scanner_name" type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" pattern="^[^\d]+$" title="Nama petugas tidak boleh mengandung angka" placeholder="Contoh: Andi Gate A"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                    <div>
                        <label for="scanner_username" class="block text-xs font-medium text-[#18184A]">Username</label>
                        <input id="scanner_username" type="text" name="username" value="{{ old('username') }}" required placeholder="andi_gate_a"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="scanner_email" class="block text-xs font-medium text-[#18184A]">Email</label>
                        <input id="scanner_email" type="email" name="email" value="{{ old('email') }}" required placeholder="andi.gate@event.com"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                    <div>
                        <label for="scanner_whatsapp" class="block text-xs font-medium text-[#18184A]">Nomor WhatsApp (Opsional)</label>
                        <input id="scanner_whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08123456789"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                </div>

                <div class="rounded-lg border border-[#E2E7F5] bg-[#F6F8FC] p-3 space-y-2">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#18184A] cursor-pointer">
                        <input type="checkbox" name="generate_code" value="1" checked class="rounded border-[#E2E7F5] text-[#3C84D8] focus:ring-[#F5A4E3]">
                        Langsung buat kode akses otomatis untuk Scanner ini
                    </label>
                    <div>
                        <label for="code_expires_at" class="block text-xs text-[#646B8A]">Masa Berlaku Kode (Opsional)</label>
                        <input id="code_expires_at" type="datetime-local" name="code_expires_at" value="{{ old('code_expires_at') }}"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] bg-white px-3 py-1.5 text-xs focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3C84D8]">
                    Simpan Akun Scanner
                </button>
            </form>
        </section>

        {{-- Buat Kode Akses --}}
        <section class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-[#18184A]">Buat Kode Akses Scanner</h2>
            <p class="mt-1 text-xs text-[#646B8A]">Kode akses bisa dikhususkan untuk satu Scanner atau dipakai bersama oleh semua Scanner Anda.</p>

            <form method="POST" action="{{ route('organizer.scanner-codes.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="code_scanner_id" class="block text-xs font-medium text-[#18184A]">Untuk Scanner</label>
                        <select id="code_scanner_id" name="scanner_id"
                                class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                            <option value="">Semua Scanner Saya</option>
                            @foreach ($scanners as $scanner)
                                <option value="{{ $scanner->id }}">{{ $scanner->name }} ({{ $scanner->username }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="code_label" class="block text-xs font-medium text-[#18184A]">Label (Opsional)</label>
                        <input id="code_label" type="text" name="label" placeholder="Contoh: Gate VIP / Shift 1"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="custom_code" class="block text-xs font-medium text-[#18184A]">Kode Kustom (Opsional)</label>
                        <input id="custom_code" type="text" name="code" placeholder="Kosongkan untuk generate otomatis"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 font-mono text-sm uppercase focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                    <div>
                        <label for="access_expires_at" class="block text-xs font-medium text-[#18184A]">Berlaku Sampai (Opsional)</label>
                        <input id="access_expires_at" type="datetime-local" name="expires_at"
                               class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-lg border border-teal-700 bg-teal-50 px-4 py-2 text-sm font-semibold text-[#23238E] hover:bg-teal-100">
                    Generate Kode Akses
                </button>
            </form>
        </section>
    </div>

    {{-- Daftar Akun Scanner --}}
    <section class="mt-8" x-data="{ editingId: null }">
        <h2 class="text-lg font-semibold text-[#18184A]">Daftar Akun Scanner</h2>
        <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama &amp; Username</th>
                        <th class="px-4 py-3 font-medium">Kontak</th>
                        <th class="px-4 py-3 font-medium">Total Scan</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($scanners as $scanner)
                        <tr class="hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3">
                                <p class="font-medium text-[#18184A]">{{ $scanner->name }}</p>
                                <p class="font-mono text-xs text-[#646B8A]">&#64;{{ $scanner->username }}</p>
                            </td>
                            <td class="px-4 py-3 text-stone-600">
                                <p>{{ $scanner->email }}</p>
                                @if ($scanner->whatsapp)
                                    <p class="text-xs text-[#646B8A]">{{ $scanner->whatsapp }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-[#18184A]">{{ $scanner->ticket_scans_count }}</td>
                            <td class="px-4 py-3">
                                @if ($scanner->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-stone-200 px-2.5 py-0.5 text-xs font-semibold text-[#18184A]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" @click="editingId = editingId === {{ $scanner->id }} ? null : {{ $scanner->id }}"
                                            class="rounded border border-[#E2E7F5] px-2.5 py-1 text-xs font-medium text-[#18184A] hover:bg-stone-100">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('organizer.scanners.toggle-status', $scanner) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-[#E2E7F5] px-2.5 py-1 text-xs font-medium text-[#18184A] hover:bg-stone-100">
                                            {{ $scanner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('organizer.scanners.destroy', $scanner) }}" onsubmit="return confirm('Hapus akun Scanner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr x-show="editingId === {{ $scanner->id }}" x-cloak class="bg-[#F6F8FC]">
                            <td colspan="5" class="px-4 py-4">
                                <form method="POST" action="{{ route('organizer.scanners.update', $scanner) }}" class="grid gap-3 sm:grid-cols-5 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-medium text-stone-600">Nama</label>
                                        <input type="text" name="name" value="{{ $scanner->name }}" required class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-stone-600">Username</label>
                                        <input type="text" name="username" value="{{ $scanner->username }}" required class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-stone-600">Email</label>
                                        <input type="email" name="email" value="{{ $scanner->email }}" required class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-stone-600">WhatsApp</label>
                                        <input type="text" name="whatsapp" value="{{ $scanner->whatsapp }}" class="mt-1 w-full rounded-lg border border-[#E2E7F5] px-2.5 py-1.5 text-xs">
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="submit" class="rounded-lg bg-[#23238E] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#3C84D8]">Simpan</button>
                                        <button type="button" @click="editingId = null" class="rounded-lg border border-[#E2E7F5] bg-white px-3 py-1.5 text-xs font-medium text-stone-600">Batal</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#646B8A]">Belum ada akun Scanner. Tambahkan petugas Scanner di form atas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Daftar Kode Akses --}}
    <section class="mt-8">
        <h2 class="text-lg font-semibold text-[#18184A]">Daftar Kode Akses Scanner</h2>
        <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode Akses</th>
                        <th class="px-4 py-3 font-medium">Scanner / Label</th>
                        <th class="px-4 py-3 font-medium">Masa Berlaku</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($accessCodes as $accessCode)
                        <tr class="hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3">
                                <div class="inline-flex items-center gap-2">
                                    <span class="rounded bg-stone-100 px-2.5 py-1 font-mono text-xs font-bold text-[#18184A]">{{ $accessCode->code }}</span>
                                    <button type="button"
                                            onclick="navigator.clipboard?.writeText('{{ $accessCode->code }}')"
                                            class="text-xs text-[#3C84D8] hover:underline">
                                        Salin
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-stone-800">{{ $accessCode->scanner ? $accessCode->scanner->name : 'Semua Scanner EO' }}</p>
                                @if ($accessCode->label)
                                    <p class="text-xs text-[#646B8A]">{{ $accessCode->label }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-stone-600">
                                {{ $accessCode->expires_at ? $accessCode->expires_at->format('d M Y, H:i') : 'Tanpa batas waktu' }}
                            </td>
                            <td class="px-4 py-3">
                                @if (! $accessCode->is_active)
                                    <span class="inline-flex rounded-full bg-stone-200 px-2.5 py-0.5 text-xs font-semibold text-[#18184A]">Nonaktif</span>
                                @elseif ($accessCode->expires_at && $accessCode->expires_at->isPast())
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Kedaluwarsa</span>
                                @else
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('organizer.scanner-codes.toggle', $accessCode) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-[#E2E7F5] px-2.5 py-1 text-xs font-medium text-[#18184A] hover:bg-stone-100">
                                            {{ $accessCode->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('organizer.scanner-codes.destroy', $accessCode) }}" onsubmit="return confirm('Hapus kode akses ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#646B8A]">Belum ada kode akses Scanner.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Riwayat Pemindaian Tiket --}}
    <section class="mt-8">
        <h2 class="text-lg font-semibold text-[#18184A]">Riwayat Pemindaian Tiket</h2>
        <div class="mt-3 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F6F8FC] text-left text-[#646B8A]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama Scanner</th>
                        <th class="px-4 py-3 font-medium">Nama Event</th>
                        <th class="px-4 py-3 font-medium">Kode Tiket</th>
                        <th class="px-4 py-3 font-medium">Waktu Pemindaian</th>
                        <th class="px-4 py-3 font-medium">Hasil Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E7F5]">
                    @forelse ($scanHistory as $scan)
                        @php
                            $badgeClass = match ($scan->result) {
                                'valid' => 'bg-green-100 text-green-800',
                                'already_used' => 'bg-amber-100 text-amber-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                'wrong_event' => 'bg-purple-100 text-purple-800',
                                default => 'bg-stone-200 text-stone-800',
                            };
                            $resultLabel = match ($scan->result) {
                                'valid' => 'Valid (Berhasil)',
                                'already_used' => 'Sudah Digunakan',
                                'cancelled' => 'Dibatalkan',
                                'wrong_event' => 'Bukan Event EO',
                                default => 'Tidak Valid',
                            };
                        @endphp
                        <tr class="hover:bg-[#F6F8FC]">
                            <td class="px-4 py-3 font-medium text-[#18184A]">{{ $scan->scanner->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $scan->concert->title ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $scan->ticket_code }}</td>
                            <td class="px-4 py-3 text-xs text-[#646B8A]">{{ $scan->scanned_at->format('d M Y, H:i:s') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $resultLabel }}
                                </span>
                                @if ($scan->message)
                                    <p class="mt-0.5 text-xs text-[#646B8A]">{{ $scan->message }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#646B8A]">Belum ada riwayat pemindaian tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $scanHistory->links() }}
        </div>
    </section>
</x-organizer-layout>
