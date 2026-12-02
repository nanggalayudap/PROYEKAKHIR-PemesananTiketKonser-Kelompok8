<x-eventra-layout title="Profil">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Profil Saya</h1>
            @include('customer.partials.profile-nav')
        </div>

        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>
        <div class="rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-eventra-layout>
