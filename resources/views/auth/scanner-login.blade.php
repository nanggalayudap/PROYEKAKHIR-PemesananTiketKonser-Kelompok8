<x-guest-layout>
    <div class="mb-6 text-center">
        <span class="inline-flex items-center rounded-full bg-[#FCE2C1] px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#9A4D00]">
            Gate Check-In
        </span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#23238E]">Login Petugas Scanner</h1>
        <p class="mt-1.5 text-sm text-[#646B8A]">Masuk menggunakan akun Scanner dan kode akses yang diberikan Event Organizer.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('scanner.login.store') }}" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-5">
        @csrf

        <div>
            <label for="identifier" class="block text-sm font-semibold text-[#18184A]">Username atau Email Scanner</label>
            <input
                id="identifier"
                type="text"
                name="identifier"
                value="{{ old('identifier') }}"
                required
                autofocus
                placeholder="andi_gate_a atau andi@event.com"
                class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-[#F6F8FC]/60 px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
            />
            <x-input-error :messages="$errors->get('identifier')" class="mt-1.5" />
        </div>

        <div>
            <label for="access_code" class="block text-sm font-semibold text-[#18184A]">Kode Akses EO</label>
            <input
                id="access_code"
                type="text"
                name="access_code"
                value="{{ old('access_code') }}"
                required
                placeholder="Contoh: SCN-XXXXXX"
                class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-[#F6F8FC]/60 px-3.5 py-2.5 font-mono text-sm uppercase text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
            />
            <x-input-error :messages="$errors->get('access_code')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            :disabled="submitting"
            :class="{ 'opacity-75 cursor-not-allowed': submitting }"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#23238E] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#3C84D8] focus:ring-offset-2 active:bg-[#18184A]"
        >
            <span x-text="submitting ? 'Memverifikasi...' : 'Masuk ke Scanner'">Masuk ke Scanner</span>
        </button>

        <div class="border-t border-[#E2E7F5] pt-4 text-center text-xs text-[#646B8A]">
            Bukan petugas Scanner?
            <a href="{{ route('login') }}" class="font-semibold text-[#3C84D8] hover:text-[#23238E] hover:underline">
                Kembali ke Login Utama
            </a>
        </div>
    </form>
</x-guest-layout>
