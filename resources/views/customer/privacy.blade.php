<x-eventra-layout title="Kebijakan Privasi">
    <div class="mx-auto max-w-2xl">
        @include('customer.partials.privacy-content')

        <p class="mt-8 rounded bg-stone-100 p-3 text-sm text-stone-600">Persetujuan diberikan saat Anda memesan tiket, melalui jendela Kebijakan Privasi di halaman konser.</p>

        <a href="{{ route('home') }}" onclick="if (history.length > 1) { history.back(); return false; }"
           class="mt-4 inline-block rounded border border-stone-300 bg-white px-5 py-2 text-sm font-medium hover:bg-stone-100">Kembali</a>
    </div>
</x-eventra-layout>
