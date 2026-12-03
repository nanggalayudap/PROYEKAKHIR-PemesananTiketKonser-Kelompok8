<x-eventra-layout title="Pembayaran">
    <div class="w-full">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Pembayaran Pesanan {{ $order->order_code }}</h1>
        <p class="mt-1 text-[#646B8A]">{{ $order->concert->title }}</p>

        {{-- Countdown --}}
        <div class="mt-6 rounded-2xl border border-[#FCE2C1] bg-[#FCE2C1]/50 p-4 text-sm text-[#18184A]"
             x-data="{
                 end: new Date('{{ $order->expires_at->toIso8601String() }}'),
                 left: '',
                 expired: false,
                 tick() {
                     const s = Math.max(0, Math.floor((this.end - new Date()) / 1000));
                     this.expired = s === 0;
                     this.left = [Math.floor(s / 3600), Math.floor(s % 3600 / 60), s % 60].map(n => String(n).padStart(2, '0')).join(':');
                 }
             }" x-init="tick(); setInterval(() => tick(), 1000)">
            <template x-if="!expired">
                <p>
                    Selesaikan pembayaran dalam <strong>15 menit</strong> sebelum <strong>{{ $order->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong>
                    (sisa waktu <strong x-text="left"></strong>). Lewat batas ini pesanan dibatalkan otomatis.
                </p>
            </template>
            <template x-if="expired">
                <p class="font-semibold text-[#BE123C]">
                    Waktu pembayaran telah habis. Silakan muat ulang halaman untuk memperbarui status pesanan.
                </p>
            </template>
        </div>

        {{-- Pembayaran Instan + Unggah Identitas + Kebijakan Privasi --}}
        <div
            class="mt-6 rounded-2xl border-2 border-[#23238E] bg-white p-6 shadow-sm"
            x-data="{
                loading: false,
                checking: false,
                hasMidtransOrder: {{ $order->midtrans_order_id ? 'true' : 'false' }},
                hasSavedIdentity: {{ $order->identity_card ? 'true' : 'false' }},
                identityPreview: null,
                identitySelected: false,
                agreedPrivacy: false,
                errorMsg: '',
                statusMsg: '',
                get canPay() {
                    return (this.hasSavedIdentity || this.identitySelected) && this.agreedPrivacy;
                },
                onIdentityChange(event) {
                    const file = event.target.files[0];
                    if (!file) {
                        this.identitySelected = false;
                        this.identityPreview = null;
                        return;
                    }
                    this.identitySelected = true;
                    this.identityPreview = URL.createObjectURL(file);
                    this.errorMsg = '';
                },
                async syncStatus(redirectWhenPending = false, snapResult = null) {
                    this.checking = true;
                    this.errorMsg = '';

                    try {
                        const res = await fetch('{{ route('orders.check-status', $order) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                snap_result: snapResult ? {
                                    order_id: snapResult.order_id ?? null,
                                    transaction_status: snapResult.transaction_status ?? null,
                                    status_code: snapResult.status_code ?? null,
                                    gross_amount: snapResult.gross_amount ? String(snapResult.gross_amount) : null,
                                    fraud_status: snapResult.fraud_status ?? null,
                                    payment_type: snapResult.payment_type ?? null,
                                } : null,
                            }),
                        });
                        const data = await res.json();

                        if (res.ok && data.paid) {
                            this.statusMsg = 'Pembayaran terkonfirmasi lunas! Mengalihkan ke E-Ticket...';
                            window.location.href = data.redirect_url;
                            return;
                        }

                        if (res.ok && data.status === 'expired') {
                            window.location.href = data.redirect_url;
                            return;
                        }

                        if (redirectWhenPending) {
                            window.location.href = '{{ route('orders.show', $order) }}';
                            return;
                        }

                        this.statusMsg = 'Pembayaran masih berstatus menunggu (pending). Jika sudah menyelesaikan pembayaran, tunggu beberapa detik lalu klik Cek Status Pembayaran.';
                    } catch {
                        this.errorMsg = 'Gagal memeriksa status pembayaran ke server.';
                    } finally {
                        this.checking = false;
                    }
                },
                async payNow() {
                    if (this.loading) return;

                    if (!this.hasSavedIdentity && !this.identitySelected) {
                        this.errorMsg = 'Unggah foto kartu identitas diri terlebih dahulu sebelum membayar.';
                        return;
                    }

                    if (!this.agreedPrivacy) {
                        this.errorMsg = 'Centang persetujuan Kebijakan Privasi EVENTRA terlebih dahulu sebelum membayar.';
                        return;
                    }

                    this.loading = true;
                    this.errorMsg = '';
                    this.statusMsg = '';

                    try {
                        const formData = new FormData();
                        const fileInput = this.$refs.identityInput;
                        if (fileInput && fileInput.files.length > 0) {
                            formData.append('identity_card', fileInput.files[0]);
                        }
                        formData.append('privacy_policy', this.agreedPrivacy ? '1' : '0');

                        const res = await fetch('{{ route('orders.snap-token', $order) }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: formData,
                        });

                        const data = await res.json();
                        if (!res.ok || !data.snap_token) {
                            const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
                            this.errorMsg = firstError || data.message || 'Gagal memulai pembayaran.';
                            this.loading = false;
                            return;
                        }

                        this.hasMidtransOrder = true;
                        this.hasSavedIdentity = true;

                        if (typeof window.snap === 'undefined') {
                            this.errorMsg = 'Layanan pembayaran belum termuat. Periksa koneksi internet Anda lalu muat ulang.';
                            this.loading = false;
                            return;
                        }

                        window.snap.pay(data.snap_token, {
                            onSuccess: async (result) => {
                                this.statusMsg = 'Pembayaran berhasil! Mengaktifkan E-Ticket...';
                                await this.syncStatus(true, result);
                            },
                            onPending: async (result) => {
                                this.statusMsg = 'Menunggu penyelesaian pembayaran. Menyinkronkan status...';
                                await this.syncStatus(false, result);
                                this.loading = false;
                            },
                            onError: () => {
                                this.errorMsg = 'Pembayaran gagal diproses. Silakan coba lagi.';
                                this.loading = false;
                            },
                            onClose: async () => {
                                await this.syncStatus(false, null);
                                this.loading = false;
                            },
                        });
                    } catch {
                        this.errorMsg = 'Terjadi kesalahan jaringan saat menghubungi server.';
                        this.loading = false;
                    }
                }
            }"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="inline-block rounded-full bg-[#F5A4E3]/40 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#23238E]">
                        Pembayaran Instan
                    </span>
                    <h2 class="mt-2 text-lg font-bold text-[#23238E]">Virtual Account, Indomaret &amp; Alfamart</h2>
                    <p class="mt-0.5 text-xs text-[#646B8A]">Otomatis terverifikasi dan E-Ticket QR langsung aktif setelah pembayaran lunas.</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-[#646B8A]">Total Tagihan</p>
                    <p class="text-2xl font-extrabold text-[#23238E]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Unggah Kartu Identitas Diri & Checklist Kebijakan Privasi --}}
            <div class="mt-5 space-y-4 border-t border-[#E2E7F5] pt-5">
                <div>
                    <label for="identity_card" class="block text-sm font-semibold text-[#18184A]">
                        1. Foto Kartu Identitas Diri (KTP / SIM / Kartu Pelajar)
                        <span class="text-xs font-normal text-[#646B8A]">(JPG/PNG, maks 2 MB)</span>
                    </label>
                    @if ($order->identity_card)
                        <p class="mt-1 text-xs font-semibold text-emerald-700">
                            &check; Kartu identitas sudah terunggah. Anda dapat langsung melanjutkan pembayaran atau mengunggah ulang jika perlu.
                        </p>
                    @endif
                    <input
                        id="identity_card"
                        x-ref="identityInput"
                        type="file"
                        name="identity_card"
                        accept="image/png,image/jpeg"
                        @change="onIdentityChange($event)"
                        class="mt-1.5 block w-full text-sm text-[#646B8A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#E0EEFF] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-[#23238E] hover:file:bg-[#FCE2C1]"
                    >
                    <img
                        x-show="identityPreview"
                        x-cloak
                        :src="identityPreview"
                        alt="Pratinjau Kartu Identitas"
                        class="mt-3 max-h-52 rounded-xl border border-[#E2E7F5] object-contain"
                    >
                </div>

                <div class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] p-3.5">
                    <label class="flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed text-[#18184A]">
                        <input
                            type="checkbox"
                            x-model="agreedPrivacy"
                            class="mt-0.5 h-4 w-4 rounded border-[#E2E7F5] text-[#23238E] focus:ring-[#3C84D8]"
                        >
                        <span>
                            Saya menyatakan bahwa data identitas yang saya unggah adalah benar, serta menyetujui
                            <a href="{{ route('privacy', ['order' => $order->id]) }}" class="font-semibold text-[#3C84D8] underline hover:text-[#23238E]">Kebijakan Privasi EVENTRA</a>
                            terkait pemrosesan data dan verifikasi tiket konser.
                        </span>
                    </label>
                </div>
            </div>

            <template x-if="errorMsg">
                <div class="mt-4 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] px-4 py-2.5 text-xs font-medium text-[#BE123C]" x-text="errorMsg"></div>
            </template>
            <template x-if="statusMsg">
                <div class="mt-4 rounded-xl border border-[#3C84D8]/30 bg-[#E0EEFF] px-4 py-2.5 text-xs font-medium text-[#23238E]" x-text="statusMsg"></div>
            </template>

            <div class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                <button
                    type="button"
                    @click="payNow()"
                    :disabled="loading || checking || !canPay"
                    class="flex-1 rounded-xl bg-[#23238E] px-4 py-3 text-sm font-bold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0"
                >
                    <span x-text="loading ? 'Mempersiapkan Pembayaran...' : 'Bayar Sekarang'"></span>
                </button>
                <button
                    type="button"
                    x-show="hasMidtransOrder"
                    x-cloak
                    @click="syncStatus(false)"
                    :disabled="loading || checking"
                    class="rounded-xl border border-[#23238E] bg-white px-4 py-3 text-sm font-bold text-[#23238E] transition hover:bg-[#E0EEFF] disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span x-text="checking ? 'Mengecek Status...' : 'Cek Status Pembayaran'"></span>
                </button>
            </div>
        </div>

        <a href="{{ route('orders.index') }}" class="mt-6 inline-block text-sm font-medium text-[#3C84D8] hover:underline">Bayar nanti, lihat Pesanan Saya</a>
    </div>

    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>
    <script>
        (() => {
            const hideSnapTestRibbon = () => {
                document.querySelectorAll('body > div, body > div > div, body > div > span').forEach((el) => {
                    if (!el.querySelector('iframe') && el.textContent.trim() === 'TEST') {
                        el.style.setProperty('display', 'none', 'important');
                    }
                });
            };
            new MutationObserver(hideSnapTestRibbon).observe(document.body, { childList: true, subtree: true });
        })();
    </script>
</x-eventra-layout>
