<footer class="mt-16 border-t border-[#E2E7F5] bg-white print:hidden">
    <!-- <div class="h-1.5 w-full bg-gradient-to-r from-[#FCE2C1] via-[#F5A4E3] to-[#3C84D8]"></div> -->
    <div class="h-1.5 w-full bg-[#FCE2C1]"></div>
    <div class="w-full px-4 py-10 sm:px-6 lg:px-10 xl:px-12">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <a href="{{ route('home') }}" class="inline-block transition-transform duration-200 hover:scale-[1.03]">
                    <x-eventra-logo class="h-20 w-auto" style="height: 8rem; width: auto;" />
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
                        <li><a href="{{ route('register') }}" class="font-semibold text-[#23238E] transition-colors hover:text-[#3C84D8]">Daftar Customer</a></li>
                        <li class="pt-1">
                            <a href="{{ route('register.organizer') }}" class="font-semibold text-[#3C84D8] transition-colors hover:text-[#23238E]">Daftar sebagai Event Organizer</a>
                            <p class="mt-0.5 text-xs text-[#646B8A]">Khusus penyelenggara acara &amp; memerlukan validasi persetujuan Admin.</p>
                        </li>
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

                <div class="mt-4 flex items-center gap-2.5">
                    <a
                        href="https://www.instagram.com/anggaayudapp?gwpx=MTNuZWl4d2xpZ2RrYw=="
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram EVENTRA"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] text-[#23238E] transition-all duration-150 hover:-translate-y-0.5 hover:border-[#F5A4E3] hover:bg-[#F5A4E3]/20 hover:text-[#23238E]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a
                        href="https://wa.me/qr/TFGIBOFRI5GGM1"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp EVENTRA"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] text-[#23238E] transition-all duration-150 hover:-translate-y-0.5 hover:border-[#3C84D8] hover:bg-[#3C84D8]/15 hover:text-[#23238E]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.77 14.01c-.24.68-1.4 1.3-1.95 1.38-.51.07-1.15.1-1.85-.12-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.83 2.04.9 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.4-.45.54-.15.15-.3.31-.13.61.18.3.78 1.28 1.67 2.08 1.15 1.02 2.11 1.34 2.41 1.49.3.15.48.12.66-.07.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.96.3.15.5.22.57.35.07.13.07.74-.17 1.42z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-[#E2E7F5] pt-6 text-xs text-[#646B8A] sm:flex-row">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-[#23238E]">EVENTRA</span>. Seluruh hak cipta dilindungi.</p>
            <p>Platform Pemesanan Tiket Konser</p>
        </div>
    </div>
</footer>
