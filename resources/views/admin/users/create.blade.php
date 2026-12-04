<x-admin-layout title="Tambah Pengguna">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Tambah Pengguna Baru</span>
    </div>

    <div class="mt-6 max-w-lg">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Tambah Pengguna Baru</h1>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm text-[#BE123C]">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" pattern="^[^\d]+$"
                       title="Nama lengkap tidak boleh mengandung angka"
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Role</label>
                <select name="role" required class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    @foreach ($daftarRole as $role)
                        <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Password (min. 8 karakter)</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Simpan Pengguna</button>
        </form>
    </div>
</x-admin-layout>
