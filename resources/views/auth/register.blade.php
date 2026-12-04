<x-guest-layout max-width="lg">
    <div class="mb-6 text-center">
        <span class="inline-flex items-center rounded-full bg-[#FCE2C1]/60 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#9A4D00]">
            Akun Pembeli / Customer
        </span>
        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#23238E]">Buat Akun Eventra</h1>
        <p class="mt-1.5 text-sm text-[#646B8A]">Daftar untuk mencari konser, memesan tiket, dan menyimpan E-Ticket.</p>
    </div>

    @if (session('register_error'))
        <div class="mb-5 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm font-medium text-[#BE123C]">
            {{ session('register_error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm text-[#BE123C]">
            <p class="font-semibold">Registrasi gagal. Mohon periksa kembali data yang Anda masukkan.</p>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('register') }}"
        x-data="{
            name: @js(old('name', '')),
            whatsapp: @js(old('whatsapp', '')),
            email: @js(old('email', '')),
            password: '',
            passwordConfirmation: '',
            showPassword: false,
            showConfirmPassword: false,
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
        class="space-y-4"
    >
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Name -->
            <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-semibold text-[#18184A]">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    x-model="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="100"
                    autofocus
                    autocomplete="name"
                    pattern="^[^\d]+$"
                    title="Nama lengkap tidak boleh mengandung angka"
                    placeholder="Masukkan nama lengkap sesuai identitas"
                    :class="nameInvalid ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                    class="mt-1.5 block w-full rounded-xl bg-[#F6F8FC]/60 px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:bg-white focus:outline-none focus:ring-2"
                />
                <p x-show="nameHasNumber" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama lengkap tidak boleh mengandung angka.</p>
                <p x-show="!nameHasNumber && nameTooLong" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama lengkap maksimal 100 karakter.</p>
                <p x-show="!nameHasNumber && !nameTooLong && nameInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nama lengkap minimal 2 karakter.</p>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-semibold text-[#18184A]">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    placeholder="contoh: budi_santoso"
                    class="mt-1.5 block w-full rounded-xl border-[#E2E7F5] bg-[#F6F8FC]/60 px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                />
                <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
            </div>

            <!-- WhatsApp -->
            <div>
                <label for="whatsapp" class="block text-sm font-semibold text-[#18184A]">Nomor WhatsApp</label>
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
                    class="mt-1.5 block w-full rounded-xl bg-[#F6F8FC]/60 px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:bg-white focus:outline-none focus:ring-2"
                />
                <p x-show="whatsappInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Nomor WhatsApp harus valid (10–15 digit angka, contoh: 081234567890).</p>
                <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
            </div>

            <!-- Email -->
            <div class="sm:col-span-2">
                <label for="email" class="block text-sm font-semibold text-[#18184A]">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    x-model="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="nama@email.com"
                    :class="emailInvalid ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                    class="mt-1.5 block w-full rounded-xl bg-[#F6F8FC]/60 px-3.5 py-2.5 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:bg-white focus:outline-none focus:ring-2"
                />
                <p x-show="emailInvalid" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Format email harus menyertakan "@" dan domain yang valid.</p>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-[#18184A]">Password</label>
                <div class="relative mt-1.5">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        x-model="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="block w-full rounded-xl border-[#E2E7F5] bg-[#F6F8FC]/60 px-3.5 py-2.5 pr-10 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:border-[#3C84D8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#646B8A] hover:text-[#23238E]"
                    >
                        <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-[#18184A]">Konfirmasi Password</label>
                <div class="relative mt-1.5">
                    <input
                        id="password_confirmation"
                        :type="showConfirmPassword ? 'text' : 'password'"
                        name="password_confirmation"
                        x-model="passwordConfirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        :class="passwordMismatch ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-300' : 'border-[#E2E7F5] focus:border-[#3C84D8] focus:ring-[#F5A4E3]'"
                        class="block w-full rounded-xl bg-[#F6F8FC]/60 px-3.5 py-2.5 pr-10 text-sm text-[#18184A] placeholder-[#646B8A] shadow-sm transition focus:bg-white focus:outline-none focus:ring-2"
                    />
                    <button
                        type="button"
                        @click="showConfirmPassword = !showConfirmPassword"
                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#646B8A] hover:text-[#23238E]"
                    >
                        <svg x-show="!showConfirmPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg x-show="showConfirmPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                    </button>
                </div>
                <p x-show="passwordMismatch" x-cloak class="mt-1.5 text-xs font-medium text-[#BE123C]">Konfirmasi password belum cocok.</p>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <button
            type="submit"
            :disabled="submitting || formInvalid"
            :class="{ 'opacity-75 cursor-not-allowed': submitting || formInvalid }"
            class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-[#23238E] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#3C84D8] focus:outline-none focus:ring-2 focus:ring-[#3C84D8] focus:ring-offset-2 active:bg-[#18184A]"
        >
            <span x-text="submitting ? 'Membuat akun...' : 'Daftar Akun Customer'">Daftar Akun Customer</span>
        </button>

        <div class="border-t border-[#E2E7F5] pt-4 text-center text-sm text-[#646B8A]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#3C84D8] hover:text-[#23238E] hover:underline">
                Masuk di sini
            </a>
        </div>

        @if (Route::has('register.organizer'))
            <div class="text-center text-xs text-[#646B8A]">
                Penyelenggara acara?
                <a href="{{ route('register.organizer') }}" class="font-semibold text-[#23238E] hover:text-[#3C84D8] hover:underline">
                    Daftar Event Organizer
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>
