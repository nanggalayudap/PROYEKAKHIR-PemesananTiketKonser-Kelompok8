<x-admin-layout title="Kelola Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Manajemen Pengguna & Hak Akses</h1>
        <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">+ Tambah Pengguna</a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email…"
               class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
        <select name="role" class="rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            <option value="">Semua Role</option>
            @foreach ($daftarRole as $role)
                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-[#E2E7F5] px-4 py-2 text-sm text-[#646B8A] hover:bg-[#F6F8FC]">Reset</a>
    </form>

    <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E7F5] bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#F6F8FC] text-left text-xs uppercase tracking-wider text-[#646B8A]">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Nama</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Role</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E7F5]">
                @forelse ($daftarPengguna as $user)
                    <tr class="transition-colors duration-150 hover:bg-[#F6F8FC]">
                        <td class="px-4 py-3 text-[#646B8A]">{{ $user->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-[#646B8A]">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @foreach ($user->getRoleNames() as $role)
                                <span class="inline-block rounded-full bg-[#E0EEFF] px-2.5 py-0.5 text-xs font-medium text-[#23238E]">{{ $role }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-[#3C84D8] hover:underline">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')">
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
