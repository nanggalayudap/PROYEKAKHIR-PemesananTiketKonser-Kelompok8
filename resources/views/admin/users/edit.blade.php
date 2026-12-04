<x-admin-layout :title="'Edit Pengguna: ' . $user->name">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Edit Pengguna</span>
    </div>

    <div class="mt-6 max-w-lg">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Edit Pengguna: {{ $user->name }}</h1>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm text-[#BE123C]">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="100" pattern="^[^\d]+$"
                       title="Nama lengkap tidak boleh mengandung angka"
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Role</label>
                <select name="role" required class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                    @foreach ($daftarRole as $role)
                        <option value="{{ $role->name }}" {{ old('role', $user->getRoleNames()->first()) === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Password Baru <span class="text-[#646B8A]">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password"
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Perbarui Pengguna</button>
        </form>
    </div>
</x-admin-layout>
