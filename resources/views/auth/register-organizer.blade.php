<x-guest-layout max-width="3xl">
    <div class="mb-6 border-b border-[#E2E7F5] pb-5 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F5A4E3]/25 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#23238E]">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                <path d="M13 5v2" />
                <path d="M13 17v2" />
                <path d="M13 11v2" />
            </svg>
            Pendaftaran Mitra Event Organizer
        </span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#23238E] sm:text-3xl">Daftar sebagai Event Organizer</h1>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm text-[#BE123C]">
            <p class="font-semibold">Pendaftaran EO gagal. Mohon periksa kembali data yang Anda masukkan.</p>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('register.organizer.store') }}"
        x-data="{
            name: @js(old('name', '')),
            whatsapp: @js(old('whatsapp', '')),
            email: @js(old('email', '')),
            password: '',
            passwordConfirmation: '',
            submitting: false,
            get nameHasNumber() {
                return /\d/.test(this.name);
            },
            get nameTooLong() {
                return this.name.trim().length > 100;
            },
            get nameInvalid() {
                return this.name.trim().length > 0 && (this.nameHasNumber || this.name.trim().length < 2 || this.nameTooLong);
            },
            get whatsappInvalid() {
                const raw = this.whatsapp.trim();
                if (raw.length === 0) return false;
                if (!/^[\d\s\-\.\(\)\+]+$/.test(raw)) return true;
                let norm = raw.replace(/[\s\-\.\(\)]+/g, '');
                if (norm.startsWith('+62')) norm = '0' + norm.slice(3);
                else if (norm.startsWith('62') && norm.length >= 11) norm = '0' + norm.slice(2);
                const digits = norm.replace(/\D+/g, '');
                return digits.length < 10 || digits.length > 15 || !/^0[2-9]\d{8,13}$/.test(norm);
            },
            get emailInvalid() {
                const val = this.email.trim();
                return val.length > 0 && (!val.includes('@') || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val));
            },
            get passwordMismatch() {
                return this.passwordConfirmation.length > 0 && this.password !== this.passwordConfirmation;
            },
            get formInvalid() {
                return this.nameInvalid || this.whatsappInvalid || this.emailInvalid || this.passwordMismatch;
            }
        }"
        @submit="if (formInvalid) { $event.preventDefault(); return; } submitting = true"
        class="space-y-6"
    >
        @csrf

        {{-- Bagian 1: Data PIC & Kontak --}}
        <div class="rounded-2xl border border-[#E2E7F5] bg-[#F6F8FC]/40 p-4 sm:p-5">
            <div class="mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#23238E] text-xs font-bold text-white">1</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#23238E]">Data Penanggung Jawab &amp; Kontak</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#18184A]">Nama Penanggung Jawab (PIC)</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        x-model="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="100"
                        autofocus
                        pattern="^[^\d]+$"
                        title="Nama PIC tidak boleh mengandung angka"
                        placeholder="Nama lengkap PIC"
                        :class="nameInvalid ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                        class="mt-1.5 block w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:outline-none focus:ring-2"
                    />
                    <p x-show="nameHasNumber" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama PIC tidak boleh mengandung angka.</p>
                    <p x-show="!nameHasNumber && nameTooLong" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama PIC maksimal 100 karakter.</p>
                    <p x-show="!nameHasNumber && !nameTooLong && nameInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama PIC minimal 2 karakter.</p>
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <label for="username" class="block text-sm font-semibold text-[#18184A]">Username</label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        placeholder="contoh: harmoni_eo"
                        class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    />
                    <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
                </div>

                <div>
                    <label for="whatsapp" class="block text-sm font-semibold text-[#18184A]">Nomor WhatsApp Aktif</label>
                    <input
                        id="whatsapp"
                        type="tel"
                        name="whatsapp"
                        x-model="whatsapp"
                        value="{{ old('whatsapp') }}"
                        required
                        inputmode="tel"
                        placeholder="081234567890"
                        :class="whatsappInvalid ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                        class="mt-1.5 block w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:outline-none focus:ring-2"
                    />
                    <p x-show="whatsappInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nomor WhatsApp harus valid (10–15 digit angka, contoh: 081234567890).</p>
                    <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#18184A]">Email Resmi EO</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        x-model="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="eo@perusahaan.com"
                        :class="emailInvalid ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                        class="mt-1.5 block w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:outline-none focus:ring-2"
                    />
                    <p x-show="emailInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Format email harus menyertakan "@" dan domain yang valid.</p>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>
            </div>
        </div>

        {{-- Bagian 2: Profil Organisasi EO --}}
        <div class="rounded-2xl border border-[#E2E7F5] bg-[#F6F8FC]/40 p-4 sm:p-5">
            <div class="mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#23238E] text-xs font-bold text-white">2</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#23238E]">Profil Perusahaan / Organisasi</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="organization_name" class="block text-sm font-semibold text-[#18184A]">Nama Perusahaan / Organisasi EO</label>
                    <input
                        id="organization_name"
                        type="text"
                        name="organization_name"
                        value="{{ old('organization_name') }}"
                        required
                        placeholder="Contoh: PT Harmoni Musik Nusantara"
                        class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    />
                    <x-input-error :messages="$errors->get('organization_name')" class="mt-1.5" />
                </div>

                <div>
                    <label for="office_address" class="block text-sm font-semibold text-[#18184A]">Alamat Kantor / Domisili EO</label>
                    <textarea
                        id="office_address"
                        name="office_address"
                        rows="3"
                        required
                        placeholder="Masukkan alamat lengkap kantor EO"
                        class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    >{{ old('office_address') }}</textarea>
                    <x-input-error :messages="$errors->get('office_address')" class="mt-1.5" />
                </div>

                <div>
                    <label for="eo_description" class="block text-sm font-semibold text-[#18184A]">Deskripsi Singkat Penyelenggara</label>
                    <textarea
                        id="eo_description"
                        name="eo_description"
                        rows="3"
                        required
                        placeholder="Ceritakan pengalaman atau jenis konser/acara yang diselenggarakan"
                        class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    >{{ old('eo_description') }}</textarea>
                    <x-input-error :messages="$errors->get('eo_description')" class="mt-1.5" />
                </div>
            </div>
        </div>

        {{-- Bagian 3: Keamanan Akun --}}
        <div class="rounded-2xl border border-[#E2E7F5] bg-[#F6F8FC]/40 p-4 sm:p-5">
            <div class="mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#23238E] text-xs font-bold text-white">3</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#23238E]">Keamanan Akun</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-semibold text-[#18184A]">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        x-model="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#18184A]">Konfirmasi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        x-model="passwordConfirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        :class="passwordMismatch ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                        class="mt-1.5 block w-full rounded-xl bg-white px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:outline-none focus:ring-2"
                    />
                    <p x-show="passwordMismatch" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Konfirmasi password belum cocok.</p>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>
            </div>
        </div>

        <button
            type="submit"
            :disabled="submitting || formInvalid"
            :class="{ 'opacity-75 cursor-not-allowed': submitting || formInvalid }"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#23238E] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#3C84D8] focus:ring-offset-2 active:bg-[#18184A]"
        >
            <span x-text="submitting ? 'Mengirim Pendaftaran...' : 'Ajukan Pendaftaran EO'">Ajukan Pendaftaran EO</span>
        </button>

        <div class="border-t border-[#E2E7F5] pt-4 text-center text-sm text-[#646B8A]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#3C84D8] hover:text-[#23238E] hover:underline">
                Masuk di sini
            </a>
        </div>

        <div class="space-y-2 pt-1 text-center text-xs text-[#646B8A]">
            <p>Khusus penyelenggara konser/acara. Akun EO memerlukan persetujuan Admin sebelum dapat digunakan.</p>
            <div class="flex flex-wrap items-center justify-center gap-2">
                <span>Butuh validasi/ACC akun?</span>
                <a
                    href="{{ config('eventra.admin_cp.whatsapp_url') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    title="WhatsApp: {{ config('eventra.admin_cp.whatsapp') }} | Email: {{ config('eventra.admin_cp.email') }}"
                    class="inline-flex items-center gap-1 rounded-full border border-[#3C84D8]/30 bg-[#E0EEFF]/60 px-3 py-1 font-semibold text-[#23238E] transition hover:bg-[#23238E] hover:text-white"
                >
                    Hubungi CP Admin
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
