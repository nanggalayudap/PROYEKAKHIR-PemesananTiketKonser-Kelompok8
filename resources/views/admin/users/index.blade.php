<x-admin-layout title="Kelola Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Manajemen Pengguna &amp; Hak Akses</h1>
            @if (($pendingEoCount ?? 0) > 0)
                <p class="mt-1 text-sm font-medium text-[#9A4D00]">
                    Ada {{ $pendingEoCount }} pendaftaran Event Organizer menunggu persetujuan (ACC).
                    <a href="{{ route('admin.users.index', ['eo_status' => 'pending']) }}" class="font-bold underline hover:text-[#23238E]">Lihat antrean EO</a>
                </p>
            @endif
        </div>
        <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">+ Tambah Pengguna</a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau EO…"
               class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
        <select name="role" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Role</option>
            @foreach ($daftarRole as $role)
                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
            @endforeach
        </select>
        <select name="eo_status" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Status EO</option>
            <option value="pending" {{ request('eo_status') === 'pending' ? 'selected' : '' }}>EO Menunggu ACC</option>
            <option value="approved" {{ request('eo_status') === 'approved' ? 'selected' : '' }}>EO Disetujui</option>
            <option value="rejected" {{ request('eo_status') === 'rejected' ? 'selected' : '' }}>EO Ditolak</option>
        </select>
        <button type="submit" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-[#E2E7F5] px-4 py-2 text-sm text-[#646B8A] hover:bg-[#F6F8FC]">Reset</a>
    </form>

    <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Nama / Organisasi</th>
                    <th class="px-4 py-3 font-medium">Kontak</th>
                    <th class="px-4 py-3 font-medium">Role &amp; Status</th>
                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($daftarPengguna as $user)
                    <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                        <td class="px-4 py-3 text-[#646B8A]">{{ $user->id }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-[#18184A]">{{ $user->name }}</p>
                            @if ($user->organization_name)
                                <p class="text-xs text-[#646B8A]">{{ $user->organization_name }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-[#646B8A]">
                            <p>{{ $user->email }}</p>
                            @if ($user->whatsapp)
                                <p class="text-xs">{{ $user->whatsapp }}</p>
                            @endif
                            @if ($user->identity_type || $user->identity_number)
                                <p class="text-xs text-[#18184A]">{{ $user->identity_type ?? 'ID' }}: {{ $user->identity_number ?? '-' }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ($user->getRoleNames() as $role)
                                    <span class="inline-block rounded-full bg-[#E0EEFF] px-2.5 py-0.5 text-xs font-medium text-[#23238E]">{{ $role }}</span>
                                @endforeach
                                @if ($user->hasRole('organizer'))
                                    @if ($user->isPendingOrganizer())
                                        <span class="inline-block rounded-full bg-[#FCE2C1] px-2.5 py-0.5 text-xs font-semibold text-[#9A4D00]">Menunggu ACC</span>
                                    @elseif ($user->isRejectedOrganizer())
                                        <span class="inline-block rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-xs font-semibold text-[#BE123C]">Ditolak</span>
                                    @else
                                        <span class="inline-block rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-xs font-semibold text-[#15803D]">Disetujui</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex flex-wrap justify-end gap-2">
                                @if ($user->hasRole('organizer') && ! $user->isApprovedOrganizer())
                                    <form action="{{ route('admin.users.approve-eo', $user) }}" method="POST"
                                          data-confirm="Akun Event Organizer {{ $user->name }} akan diaktifkan dan diizinkan membuat konser."
                                          data-confirm-title="Setujui (ACC) Event Organizer"
                                          data-confirm-btn="Ya, ACC EO">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-md bg-[#15803D] px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#166534]">ACC EO</button>
                                    </form>
                                @endif

                                @if ($user->hasRole('organizer') && $user->isPendingOrganizer())
                                    <form action="{{ route('admin.users.reject-eo', $user) }}" method="POST"
                                          data-confirm="Pendaftaran Event Organizer {{ $user->name }} akan ditolak."
                                          data-confirm-title="Tolak Event Organizer"
                                          data-confirm-btn="Ya, Tolak"
                                          data-confirm-variant="danger">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-md bg-[#FFE4E6] px-2.5 py-1 text-xs font-semibold text-[#BE123C] hover:bg-rose-200">Tolak EO</button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.users.edit', $user) }}" class="text-[#3C84D8] hover:underline">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      data-confirm="Akun {{ $user->name }} akan dihapus permanen dari sistem."
                                      data-confirm-title="Hapus Akun Pengguna"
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
                        <td colspan="5" class="px-4 py-10 text-center text-[#646B8A]">Data pengguna tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $daftarPengguna->withQueryString()->links() }}</div>
</x-admin-layout>
