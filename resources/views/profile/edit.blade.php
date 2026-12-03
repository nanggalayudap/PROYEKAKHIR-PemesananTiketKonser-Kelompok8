<x-eventra-layout title="Profil">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Profil Saya</h1>
            @include('customer.partials.profile-nav')
        </div>

        @if (session('profile_incomplete'))
            <div class="rounded-2xl border border-[#F59E0B]/40 bg-[#FCE2C1]/60 px-4 py-3.5 text-sm font-medium text-[#9A4D00]">
                {{ session('profile_incomplete') }}
            </div>
        @elseif ($user->hasRole('customer') && ! $user->isProfileComplete())
            <div class="rounded-2xl border border-[#3C84D8]/30 bg-[#E0EEFF]/60 px-4 py-3.5 text-sm text-[#18184A]">
                <p class="font-semibold text-[#23238E]">Lengkapi Profil Sebelum Memesan Tiket</p>
                <p class="mt-0.5 text-xs text-[#646B8A]">
                    Pastikan nama lengkap, nomor WhatsApp aktif (10–15 digit), serta tipe dan nomor identitas (KTP/SIM/Paspor/Kartu Pelajar) sudah terisi untuk kebutuhan validasi E-Ticket saat masuk acara.
                </p>
            </div>
        @endif

        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm sm:p-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm sm:p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-eventra-layout>
