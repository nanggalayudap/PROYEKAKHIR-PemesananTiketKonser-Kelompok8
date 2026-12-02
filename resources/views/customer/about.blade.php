<x-eventra-layout title="Tentang Kami">
    {{-- Hero Section --}}
    <section class="rounded-2xl border border-[#E2E7F5] bg-gradient-to-br from-[#FCE2C1]/35 via-white to-[#F5A4E3]/25 p-8 text-center shadow-sm sm:p-12">
        <span class="inline-block rounded-full bg-[#FCE2C1] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#9A4D00]">
            Tentang Eventra
        </span>

        <div class="mt-5">
            <x-eventra-logo class="mx-auto h-16 w-auto" />
        </div>

        <h1 class="mx-auto mt-5 max-w-2xl text-2xl font-bold tracking-tight text-[#23238E] sm:text-4xl">
            Menghubungkan Energi Panggung dengan Pengalaman Tanpa Ribet.
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-[#646B8A] sm:text-base">
            EVENTRA adalah platform pemesanan tiket konser digital yang mempertemukan penikmat musik, Event Organizer, dan kurator acara dalam satu alur yang jelas dan terpercaya.
        </p>
    </section>

    {{-- Misi Kami --}}
    <section class="mt-8 rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm sm:p-8">
        <div class="grid gap-6 md:grid-cols-3 md:items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#3C84D8]">Misi Kami</span>
                <h2 class="mt-1 text-xl font-bold text-[#23238E] sm:text-2xl">Tiket Aman, Acara Lancar.</h2>
            </div>
            <div class="md:col-span-2 space-y-2.5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                <p class="text-[#18184A]">
                    Antusiasme menonton konser tidak seharusnya terganggu oleh proses pembelian yang rumit atau keraguan soal keaslian tiket.
                </p>
                <p>
                    EVENTRA menyederhanakan publikasi konser terkurasi, pengaturan kuota tiket <em>real-time</em>, verifikasi pembayaran yang transparan, hingga penerbitan E-Ticket instan.
                </p>
            </div>
        </div>
    </section>

    {{-- Bagaimana EVENTRA Bekerja --}}
    <section class="mt-10">
        <h2 class="text-xl font-bold text-[#23238E] sm:text-2xl">Bagaimana EVENTRA Bekerja</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md">
                <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#E0EEFF] text-sm font-bold text-[#23238E]">1</div>
                <h3 class="mt-3.5 font-semibold text-[#18184A]">Kurasi & Moderasi Acara</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[#646B8A]">
                    Setiap konser ditinjau oleh Admin sebelum tayang di katalog agar informasi acara tetap akurat.
                </p>
            </div>

            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md">
                <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#F5A4E3]/30 text-sm font-bold text-[#23238E]">2</div>
                <h3 class="mt-3.5 font-semibold text-[#18184A]">Kendali Event Organizer</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[#646B8A]">
                    EO leluasa mengatur kategori tiket, kuota, dan memantau transaksi tiket otomatis langsung dari dashboard.
                </p>
            </div>

            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md">
                <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#FCE2C1] text-sm font-bold text-[#9A4D00]">3</div>
                <h3 class="mt-3.5 font-semibold text-[#18184A]">E-Ticket Instan</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[#646B8A]">
                    Setelah pembayaran disetujui, E-Ticket dengan kode unik langsung aktif dan siap dicetak kapan saja.
                </p>
            </div>

            <div class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md">
                <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#DCFCE7] text-sm font-bold text-[#15803D]">4</div>
                <h3 class="mt-3.5 font-semibold text-[#18184A]">Check-In Anti-Duplikasi</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[#646B8A]">
                    Validasi gate memastikan setiap kode tiket hanya bisa digunakan satu kali saat hari acara.
                </p>
            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section class="mt-12 rounded-2xl bg-[#23238E] p-8 text-center text-white shadow-sm sm:p-10">
        <h2 class="text-xl font-bold sm:text-2xl">Siap Menemukan Konser Favoritmu Berikutnya?</h2>
        <p class="mx-auto mt-2 max-w-xl text-sm text-[#E0EEFF]">
            Jelajahi jadwal konser terbaru atau daftar sekarang untuk mulai memesan tiket bersama EVENTRA.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('concerts.index') }}"
               class="rounded-xl bg-[#FCE2C1] px-5 py-2.5 text-sm font-semibold text-[#23238E] transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-md">
                Jelajahi Konser
            </a>
            <a href="{{ route('privacy') }}"
               class="rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#23238E]">
                Kebijakan Privasi
            </a>
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-[#3C84D8] px-5 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#23238E] hover:shadow-md">
                    Daftar Sekarang
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="rounded-xl bg-[#3C84D8] px-5 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#23238E] hover:shadow-md">
                    Buka Dashboard
                </a>
            @endguest
        </div>
    </section>
</x-eventra-layout>
