<x-organizer-layout title="Buat Konser Baru">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('organizer.concerts.index') }}" class="text-sm text-[#3C84D8] hover:underline">Kembali</a>
        <span class="text-[#E2E7F5]">/</span>
        <span class="text-sm text-[#646B8A]">Buat Konser Baru</span>
    </div>

    <div class="mt-6 max-w-xl">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Buat Konser Baru</h1>
        <p class="mt-1 text-sm text-[#646B8A]">Konser akan dibuat dengan status <strong>draft</strong> dan menunggu moderasi admin sebelum tayang.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-3 text-sm text-[#BE123C]">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('organizer.concerts.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Judul Konser</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Genre Musik <span class="text-[#646B8A]">(opsional)</span></label>
                <input type="text" name="genre" value="{{ old('genre') }}" placeholder="Contoh: Pop, Indie, Rock, Jazz"
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Poster / Banner <span class="text-[#646B8A]">(jpg, png, webp, maks 2 MB)</span></label>
                <input type="file" name="banner" accept="image/*"
                       class="w-full text-sm text-[#646B8A] file:mr-3 file:rounded-lg file:border-0 file:bg-[#E0EEFF] file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-[#23238E] hover:file:bg-[#FCE2C1]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Line-Up Artis</label>
                <input type="text" name="lineup" value="{{ old('lineup') }}" placeholder="Contoh: Hindia, .Feast, NIKI" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-[#18184A] mb-1">Kota</label>
                    <input type="text" name="city" value="{{ old('city') }}" required
                           class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#18184A] mb-1">Lokasi Venue</label>
                    <input type="text" name="venue" value="{{ old('venue') }}" required
                           class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Tanggal & Jam Acara</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" required
                       class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Deskripsi Acara</label>
                <textarea name="description" rows="5" required
                          class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#18184A] mb-1">Syarat &amp; Ketentuan (opsional, 1 poin per baris)</label>
                <textarea name="terms_and_conditions" rows="4" placeholder="Kosongkan untuk menggunakan Syarat &amp; Ketentuan standar Eventra"
                          class="w-full rounded-lg border border-[#E2E7F5] px-3 py-2 text-sm focus:border-[#3C84D8] focus:outline-none focus:ring-1 focus:ring-[#F5A4E3]">{{ old('terms_and_conditions') }}</textarea>
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">
                Simpan & Lanjut Atur Kategori Tiket
            </button>
        </form>
    </div>
</x-organizer-layout>
