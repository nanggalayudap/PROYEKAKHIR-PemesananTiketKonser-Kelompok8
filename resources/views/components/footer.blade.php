<footer class="mt-16 border-t border-[#E2E7F5] bg-white print:hidden">
    <div class="h-1.5 w-full bg-gradient-to-r from-[#FCE2C1] via-[#F5A4E3] to-[#3C84D8]"></div>
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <a href="{{ route('home') }}" class="inline-block transition-transform duration-200 hover:scale-[1.03]">
                    <x-eventra-logo class="h-10 w-auto" />
                </a>
                <p class="mt-3 text-sm leading-relaxed text-[#646B8A]">
                    Platform pemesanan tiket konser digital dengan kurasi acara, pembayaran transparan, dan E-Ticket instan.
                </p>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#23238E]">Navigasi</h3>
                <ul class="mt-3 space-y-2 text-sm text-[#646B8A]">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-[#3C84D8]">Beranda</a></li>
                    <li><a href="{{ route('concerts.index') }}" class="transition-colors hover:text-[#3C84D8]">Jelajahi Konser</a></li>
                    <li><a href="{{ route('about') }}" class="transition-colors hover:text-[#3C84D8]">Tentang Kami</a></li>
                    <li><a href="{{ route('privacy') }}" class="transition-colors hover:text-[#3C84D8]">Kebijakan Privasi</a></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="transition-colors hover:text-[#3C84D8]">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="font-semibold text-[#23238E] transition-colors hover:text-[#3C84D8]">Daftar Sekarang</a></li>
                    @else
                        <li><a href="{{ route('dashboard') }}" class="font-semibold text-[#23238E] transition-colors hover:text-[#3C84D8]">Dashboard Saya</a></li>
                    @endguest
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#23238E]">Layanan</h3>
                <ul class="mt-3 space-y-2 text-sm text-[#646B8A]">
                    <li>Kurasi & Moderasi Acara</li>
                    <li>Kendali Event Organizer</li>
                    <li>Pemesanan & E-Ticket Instan</li>
                    <li>Validasi Check-In Gate</li>
                </ul>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-[#E2E7F5] pt-6 text-xs text-[#646B8A] sm:flex-row">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-[#23238E]">EVENTRA</span>. Seluruh hak cipta dilindungi.</p>
            <p>Platform Pemesanan Tiket Konser</p>
        </div>
    </div>
</footer>
