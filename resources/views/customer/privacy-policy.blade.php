<x-eventra-layout title="Kebijakan Privasi">
    <div
        class="mx-auto max-w-5xl"
        x-data="{
            activeId: 'pengantar',
            init() {
                const sections = document.querySelectorAll('[data-privacy-section]');
                if (!sections.length) return;
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            this.activeId = entry.target.id;
                        }
                    });
                }, {
                    rootMargin: '-15% 0px -70% 0px',
                    threshold: 0.05
                });
                sections.forEach((el) => observer.observe(el));
            }
        }"
    >
        {{-- Breadcrumb & Back to Payment --}}
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[#646B8A]">
                <a href="{{ route('home') }}" class="font-medium text-[#3C84D8] hover:text-[#23238E] hover:underline">Beranda</a>
                <span aria-hidden="true">&rsaquo;</span>
                <span class="font-medium text-[#18184A]">Kebijakan Privasi &amp; Pemrosesan Data</span>
            </nav>

            @if (request()->filled('order'))
                <a href="{{ route('orders.payment', request('order')) }}"
                   class="inline-flex items-center rounded-xl bg-[#23238E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#3C84D8]">
                    Kembali ke Pembayaran
                </a>
            @endif
        </div>

        {{-- Page Title --}}
        <header class="mt-5 border-b border-[#E2E7F5] pb-6">
            <h1 class="text-3xl font-bold tracking-tight text-[#23238E] sm:text-4xl">
                Kebijakan Privasi &amp; Pemrosesan Data
            </h1>
            <p class="mt-2 text-xs font-medium text-[#646B8A]">
                Terakhir diperbarui: 02 Desember 2026 &bull; EVENTRA
            </p>
        </header>

        @php
            $tocItems = [
                ['id' => 'pengantar', 'label' => 'Pengantar'],
                ['id' => 'poin-1', 'label' => 'Data Pribadi yang Dikumpulkan'],
                ['id' => 'poin-2', 'label' => 'Tujuan Penggunaan Data'],
                ['id' => 'poin-3', 'label' => 'Batas Waktu Pembayaran & Riwayat'],
                ['id' => 'poin-4', 'label' => 'Berbagi Data dengan Pihak Terkait'],
                ['id' => 'poin-5', 'label' => 'Penyimpanan & Keamanan Data'],
                ['id' => 'poin-6', 'label' => 'Hak Pengguna & Tanggung Jawab'],
            ];
        @endphp

        {{-- 2-Column Editorial Layout (Sidebar + Content) --}}
        <style>
            .privacy-split { display: flex; flex-direction: column; gap: 2rem; margin-top: 2rem; }
            [data-privacy-section] { scroll-margin-top: 6rem; }
            @media (min-width: 768px) {
                .privacy-split { flex-direction: row; align-items: flex-start; gap: 2.75rem; }
                .privacy-sidebar { width: 250px; flex-shrink: 0; position: sticky; top: 6rem; }
                .privacy-content { flex: 1 1 0%; min-width: 0; }
            }
        </style>
        <div class="privacy-split">

            {{-- Div 1 (Kiri): Sidebar Daftar Isi --}}
            <div class="privacy-sidebar">
                <nav aria-label="Daftar Isi" class="space-y-3">
                    @foreach ($tocItems as $item)
                        <a href="#{{ $item['id'] }}"
                           @click="activeId = '{{ $item['id'] }}'"
                           :class="activeId === '{{ $item['id'] }}'
                                ? 'text-[#3C84D8] font-semibold'
                                : 'text-[#18184A] font-semibold hover:text-[#3C84D8]'"
                           class="block text-sm leading-snug transition-colors duration-150">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Div 2 (Kanan): Konten Utama --}}
            <div class="privacy-content space-y-10">

                {{-- Pengantar --}}
                <section id="pengantar" data-privacy-section class="scroll-mt-24 space-y-4">
                    <h2 class="text-xl font-bold text-[#18184A]">Pengantar</h2>
                    <div class="space-y-4 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <p>
                            Selamat datang di <strong class="text-[#18184A]">EVENTRA</strong> (<em>Platform Tiket Digital</em>). Kebijakan ini merupakan bentuk persetujuan Anda terhadap EVENTRA dalam hal pengumpulan, penggunaan, penyimpanan, dan pengelolaan data pribadi sesuai peraturan perundang-undangan yang berlaku terkait perlindungan data pribadi.
                        </p>
                        <p>
                            Dengan mendaftarkan akun, memesan tiket, mengunggah dokumen verifikasi, atau menggunakan layanan EVENTRA, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan dalam kebijakan privasi ini.
                        </p>
                        <p>
                            Jika Anda menyampaikan informasi pribadi milik pihak lain kepada EVENTRA (misalnya nama pemegang tiket untuk rekan atau keluarga dalam satu pesanan), Anda menyatakan telah mendapatkan izin dari pihak tersebut untuk pemrosesan data terkait.
                        </p>
                    </div>
                </section>

                {{-- Poin 1 --}}
                <section id="poin-1" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">1. Data Pribadi yang Dikumpulkan</h2>
                    <p class="text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        Untuk mendukung kelancaran pemesanan tiket dan keamanan penyelenggaraan konser, EVENTRA mengumpulkan kategori data berikut:
                    </p>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Data Identitas &amp; Akun:</strong> Nama lengkap, <em>username</em>, alamat email, nomor telepon/WhatsApp, serta kata sandi terenkripsi saat mendaftar sebagai <em>Customer</em>, <em>Event Organizer</em>, maupun petugas operasional acara.</li>
                        <li><strong class="text-[#18184A]">Data Verifikasi Identitas Diri:</strong> Foto atau pindaian kartu identitas resmi (KTP, SIM, Paspor, atau Kartu Pelajar/Mahasiswa) yang diunggah saat proses verifikasi pembayaran.</li>
                        <li><strong class="text-[#18184A]">Data Transaksi &amp; Pembayaran:</strong> Rincian konser yang dipesan, kategori dan jumlah tiket, kode pesanan unik, waktu pembuatan transaksi, status pembayaran, metode pembayaran (termasuk melalui Midtrans), serta bukti pembayaran yang diunggah.</li>
                        <li><strong class="text-[#18184A]">Data E-Ticket &amp; Kehadiran (<em>Check-In</em>):</strong> Kode tiket unik (<code class="rounded bg-white px-1.5 py-0.5 font-mono text-xs text-[#23238E]">ticket_code</code>), informasi QR Code E-Ticket yang dihasilkan secara dinamis, serta catatan waktu dan status pemindaian di pintu masuk acara.</li>
                        <li><strong class="text-[#18184A]">Data Teknis Dasar:</strong> Informasi sesi masuk (<em>login session</em>) dan log aktivitas sistem untuk menjaga keamanan akses berbasis peran (<em>Role-Based Access Control</em>).</li>
                    </ul>
                </section>

                {{-- Poin 2 --}}
                <section id="poin-2" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">2. Tujuan Penggunaan Data</h2>
                    <p class="text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        Seluruh data digunakan secara terbatas dan proporsional untuk kepentingan operasional layanan EVENTRA:
                    </p>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Verifikasi Keabsahan Transaksi:</strong> Memastikan pemesanan dan pembayaran dilakukan secara sah oleh pemesan yang sebenarnya.</li>
                        <li><strong class="text-[#18184A]">Pencegahan Percaloan &amp; Penyalahgunaan Tiket:</strong> Mencocokkan identitas pemesan dengan kepemilikan E-Ticket guna meminimalkan praktik percaloan maupun pemalsuan tiket.</li>
                        <li><strong class="text-[#18184A]">Penerbitan &amp; Validasi E-Ticket:</strong> Menerbitkan E-Ticket digital dengan kode QR unik setelah pembayaran lunas (<em>paid</em>), serta memvalidasi keaslian tiket di pintu masuk agar setiap tiket hanya dapat digunakan satu kali (<em>anti-duplikasi</em>).</li>
                        <li><strong class="text-[#18184A]">Komunikasi &amp; Layanan Pengguna:</strong> Menyampaikan informasi status pesanan, batas waktu pembayaran, serta pembaruan jadwal acara.</li>
                        <li><strong class="text-[#18184A]">Administrasi Penyelenggara Acara:</strong> Membantu <em>Event Organizer</em> terkait dan <em>Admin</em> EVENTRA dalam merekapitulasi penjualan tiket dan menjaga kuota penonton.</li>
                    </ul>
                </section>

                {{-- Poin 3 --}}
                <section id="poin-3" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">3. Batas Waktu Pembayaran (1 Jam) &amp; Penghapusan Riwayat</h2>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Batas Waktu Pembayaran 1 Jam (60 Menit):</strong> Setiap pesanan tiket memiliki batas waktu penyelesaian pembayaran selama <strong>1 jam (60 menit)</strong> sejak transaksi dibuat.</li>
                        <li><strong class="text-[#18184A]">Status Kedaluwarsa (<em>Expired</em>) &amp; Pengembalian Kuota:</strong> Jika melewati batas waktu 1 jam tanpa pembayaran terkonfirmasi, pesanan otomatis berstatus <em>expired</em> dan kuota tiket dikembalikan ke katalog acara.</li>
                        <li><strong class="text-[#18184A]">Hak Penghapusan Riwayat Kedaluwarsa:</strong> Anda dapat menghapus riwayat pesanan berstatus <em>expired</em> secara mandiri melalui halaman <strong>Riwayat Pesanan</strong>, termasuk pembersihan berkas unggahan terkait transaksi tersebut.</li>
                        <li><strong class="text-[#18184A]">Pembatasan Transaksi Aktif:</strong> Pesanan yang masih dalam masa tunggu pembayaran aktif maupun yang telah berstatus lunas (<em>paid</em>) dikunci agar tidak dapat dihapus demi keperluan audit dan validasi di lokasi acara.</li>
                    </ul>
                </section>

                {{-- Poin 4 --}}
                <section id="poin-4" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">4. Berbagi Data dengan Pihak Terkait</h2>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Event Organizer &amp; Petugas Gerbang (<em>Scanner</em>):</strong> Data pemesanan dan foto identitas hanya dapat diakses oleh <em>Event Organizer</em> penyelenggara konser terkait untuk verifikasi pembayaran, sedangkan petugas <em>Scanner</em> hanya menerima data validasi kode tiket saat <em>check-in</em>.</li>
                        <li><strong class="text-[#18184A]">Penyedia Layanan Pembayaran:</strong> Apabila transaksi diproses melalui gerbang pembayaran mitra (seperti Midtrans), data tagihan yang relevan diteruskan secara aman untuk penyelesaian transaksi.</li>
                        <li><strong class="text-[#18184A]">Tanpa Penjualan Data:</strong> EVENTRA tidak menjual, menyewakan, atau memperdagangkan data pribadi Anda kepada pihak ketiga mana pun.</li>
                    </ul>
                </section>

                {{-- Poin 5 --}}
                <section id="poin-5" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">5. Penyimpanan &amp; Keamanan Data</h2>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Enkripsi &amp; Kontrol Akses:</strong> Kata sandi disimpan menggunakan <em>hashing</em> satu arah yang aman, dan seluruh rute transaksi maupun manajemen dilindungi kontrol akses berbasis peran.</li>
                        <li><strong class="text-[#18184A]">Penyimpanan Berkas Terkendali:</strong> Bukti pembayaran dan foto kartu identitas disimpan pada direktori penyimpanan terpisah dan hanya ditampilkan kepada pihak yang berwenang.</li>
                        <li><strong class="text-[#18184A]">QR Code Tanpa Penyimpanan Lokal:</strong> QR Code E-Ticket dihasilkan secara dinamis dari kode unik tiket tanpa menyimpan berkas gambar QR secara permanen di server.</li>
                    </ul>
                </section>

                {{-- Poin 6 --}}
                <section id="poin-6" data-privacy-section class="scroll-mt-24 space-y-4 border-t border-[#E2E7F5] pt-8">
                    <h2 class="text-xl font-bold text-[#18184A]">6. Hak Pengguna &amp; Tanggung Jawab Akun</h2>
                    <ul class="list-disc space-y-2.5 pl-5 text-sm leading-relaxed text-[#646B8A] sm:text-base">
                        <li><strong class="text-[#18184A]">Pembaruan &amp; Penghapusan Akun:</strong> Anda dapat memperbarui informasi profil, mengganti kata sandi, maupun menghapus akun secara mandiri melalui halaman <strong>Profil Saya</strong>.</li>
                        <li><strong class="text-[#18184A]">Kerahasiaan E-Ticket:</strong> Anda bertanggung jawab menjaga kerahasiaan kata sandi serta tidak membagikan kode unik maupun QR Code E-Ticket kepada pihak lain sebelum <em>check-in</em>.</li>
                    </ul>

                    <div class="pt-4">
                        @if (request()->filled('order'))
                            <a href="{{ route('orders.payment', request('order')) }}"
                               class="inline-flex items-center rounded-xl bg-[#23238E] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3C84D8]">
                                Kembali ke Pembayaran
                            </a>
                        @elseif (auth()->check() && auth()->user()->hasRole('customer'))
                            <a href="{{ route('orders.index') }}"
                               class="inline-flex items-center rounded-xl bg-[#23238E] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3C84D8]">
                                Kembali ke Pesanan Saya
                            </a>
                        @else
                            <a href="{{ route('home') }}"
                               class="inline-flex items-center rounded-xl bg-[#23238E] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3C84D8]">
                                Kembali ke Beranda
                            </a>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-eventra-layout>
