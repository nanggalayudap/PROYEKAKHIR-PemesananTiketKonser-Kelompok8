<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kebijakan Privasi - Eventra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-stone-900 antialiased">
    <div class="mx-auto max-w-2xl px-5 pb-44 pt-5">
        @include('customer.partials.privacy-content')
    </div>

    {{-- Satu tombol Kembali: dicentang = kembali dengan menyetujui, tidak dicentang = kembali tanpa menyetujui --}}
    <form method="POST" action="{{ route('privacy.accept') }}" class="fixed inset-x-0 bottom-0 border-t border-stone-200 bg-white px-5 py-3 shadow-lg">
        @csrf
        <label class="flex items-start gap-2 text-sm">
            <input type="checkbox" name="accept_privacy" value="1" class="mt-0.5 rounded border-stone-300 text-teal-700 focus:ring-teal-600">
            <span>Saya telah membaca dan menyetujui Kebijakan Privasi Eventra, termasuk pemrosesan foto identitas saya untuk verifikasi pembelian.</span>
        </label>
        <div class="mt-3 flex flex-wrap items-center gap-3">
            <button type="submit" class="rounded bg-teal-700 px-5 py-2 text-sm font-medium text-white hover:bg-teal-800">Kembali</button>
        </div>
    </form>
</body>
</html>
