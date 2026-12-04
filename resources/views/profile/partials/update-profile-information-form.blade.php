<section>
    <header>
        <h2 class="text-lg font-bold text-[#23238E]">
            Informasi Profil &amp; Identitas Pemesan
        </h2>

        <p class="mt-1 text-sm text-[#646B8A]">
            Data ini digunakan untuk verifikasi kepemilikan tiket dan koordinasi E-Ticket saat masuk area acara.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="name" value="Nama Lengkap (sesuai identitas)" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div>
                        <p class="mt-2 text-sm text-gray-800">
                            Email Anda belum terverifikasi.
                            <button form="send-verification" class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Kirim ulang email verifikasi.
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm font-medium text-green-600">
                                Tautan verifikasi baru telah dikirim ke email Anda.
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <x-input-label for="whatsapp" value="Nomor WhatsApp / Telepon Aktif" />
                <x-text-input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" placeholder="081234567890" class="mt-1 block w-full" :value="old('whatsapp', $user->whatsapp)" required />
                <p class="mt-1 text-xs text-[#646B8A]">Wajib 10–15 digit angka (contoh: 081234567890).</p>
                <x-input-error class="mt-2" :messages="$errors->get('whatsapp')" />
            </div>

            <div>
                <x-input-label for="identity_type" value="Tipe Identitas" />
                <select id="identity_type" name="identity_type" @required($user->hasRole('customer')) class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#3C84D8] focus:ring-[#3C84D8] text-sm">
                    <option value="">-- Pilih Tipe Identitas --</option>
                    @foreach (['KTP', 'SIM', 'Paspor', 'Kartu Pelajar'] as $type)
                        <option value="{{ $type }}" @selected(old('identity_type', $user->identity_type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('identity_type')" />
            </div>

            <div>
                <x-input-label for="identity_number" value="Nomor Identitas (NIK / SIM / Paspor)" />
                <x-text-input id="identity_number" name="identity_number" type="text" placeholder="Masukkan nomor identitas" class="mt-1 block w-full" :value="old('identity_number', $user->identity_number)" :required="$user->hasRole('customer')" />
                <x-input-error class="mt-2" :messages="$errors->get('identity_number')" />
            </div>

            @if ($user->hasRole('organizer'))
                <div class="sm:col-span-2">
                    <x-input-label for="organization_name" value="Nama Perusahaan / Organisasi EO" />
                    <x-text-input id="organization_name" name="organization_name" type="text" placeholder="Contoh: PT Harmoni Musik Nusantara" class="mt-1 block w-full" :value="old('organization_name', $user->organization_name)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('organization_name')" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label for="office_address" value="Alamat Kantor / Domisili EO" />
                    <textarea id="office_address" name="office_address" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#3C84D8] focus:ring-[#3C84D8]" placeholder="Masukkan alamat lengkap kantor EO">{{ old('office_address', $user->office_address) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('office_address')" />
                </div>

                <div class="sm:col-span-2">
                    <x-input-label for="eo_description" value="Deskripsi Singkat Penyelenggara" />
                    <textarea id="eo_description" name="eo_description" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#3C84D8] focus:ring-[#3C84D8]" placeholder="Ceritakan pengalaman atau jenis konser/acara yang diselenggarakan">{{ old('eo_description', $user->eo_description) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('eo_description')" />
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <x-primary-button>Simpan Profil</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-[#15803D]"
                >Profil berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
