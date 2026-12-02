@php
    $qris = $order->concert->organizer->qris_image ?? null;
    $qrisPayload = "EVENTRA|{$order->order_code}|IDR{$order->total_price}";
@endphp
<x-eventra-layout title="Pembayaran">
    <div class="mx-auto max-w-2xl">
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
                    Selesaikan pembayaran dalam <strong>1 jam (60 menit)</strong> sebelum <strong>{{ $order->expires_at->format('d M Y, H:i') }}</strong>
                    (sisa waktu <strong x-text="left"></strong>). Lewat batas ini pesanan dibatalkan otomatis.
                </p>
            </template>
            <template x-if="expired">
                <p class="font-semibold text-[#BE123C]">
                    Waktu pembayaran telah habis. Silakan muat ulang halaman untuk memperbarui status pesanan.
                </p>
            </template>
        </div>

        {{-- QRIS Card --}}
        <div
            class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-6 text-center shadow-sm"
            x-data="{
                copiedCode: false,
                copiedAmount: false,
                copyText(text, key) {
                    navigator.clipboard.writeText(text);
                    this[key] = true;
                    setTimeout(() => this[key] = false, 2000);
                }
            }"
        >
            <span class="inline-block rounded-full bg-[#E0EEFF] px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#23238E]">
                QRIS · EVENTRA OFFICIAL
            </span>

            <p class="mt-4 text-sm text-[#646B8A]">Total yang harus dibayar</p>
            <p class="text-3xl font-extrabold text-[#23238E]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

            <div class="mt-4 flex flex-wrap justify-center gap-2">
                <button type="button" @click="copyText('{{ $order->order_code }}', 'copiedCode')"
                        class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3 py-1.5 text-xs font-semibold text-[#18184A] transition hover:border-[#3C84D8] hover:text-[#23238E]">
                    <span x-text="copiedCode ? '✓ Kode Invoice Disalin' : 'Salin Kode: {{ $order->order_code }}'"></span>
                </button>
                <button type="button" @click="copyText('{{ (int) $order->total_price }}', 'copiedAmount')"
                        class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3 py-1.5 text-xs font-semibold text-[#18184A] transition hover:border-[#3C84D8] hover:text-[#23238E]">
                    <span x-text="copiedAmount ? '✓ Nominal Disalin' : 'Salin Nominal'"></span>
                </button>
            </div>

            <div class="mx-auto mt-5 w-fit rounded-2xl border border-[#E2E7F5] bg-white p-4 shadow-sm">
                @if ($qris)
                    <img src="{{ asset('storage/' . $qris) }}" alt="QRIS penyelenggara" class="mx-auto w-56 rounded-lg object-contain">
                @elseif (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class))
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(190)->generate($qrisPayload) !!}
                @else
                    <div class="flex h-44 w-44 items-center justify-center rounded-xl bg-[#F6F8FC] font-mono text-xs text-[#23238E]">
                        {{ $qrisPayload }}
                    </div>
                @endif
            </div>
            <p class="mt-3 text-xs text-[#646B8A]">Pindai kode QR di atas menggunakan aplikasi e-wallet atau mobile banking pilihanmu.</p>
        </div>

        {{-- Upload Form: Bukti Transfer + Identitas Diri + Kebijakan Privasi --}}
        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#23238E]">Konfirmasi Pembayaran &amp; Identitas</h2>
            <p class="mt-1 text-xs text-[#646B8A]">Unggah bukti transfer dan foto identitas diri yang valid untuk verifikasi oleh penyelenggara.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-[#BE123C]/20 bg-[#FFE4E6] p-3 text-xs text-[#BE123C]">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('orders.proof', $order) }}"
                enctype="multipart/form-data"
                x-data="{
                    proofPreview: null,
                    identityPreview: null,
                    previewFile(event, target) {
                        const file = event.target.files[0];
                        if (!file) { this[target] = null; return; }
                        this[target] = URL.createObjectURL(file);
                    }
                }"
                class="mt-5 space-y-5"
            >
                @csrf

                {{-- Bukti Pembayaran --}}
                <div>
                    <label for="payment_proof" class="block text-sm font-semibold text-[#18184A]">
                        1. Foto Bukti Pembayaran <span class="text-xs font-normal text-[#646B8A]">(JPG/PNG, maks 2 MB)</span>
                    </label>
                    <input id="payment_proof" type="file" name="payment_proof" accept="image/png,image/jpeg" required
                           @change="previewFile($event, 'proofPreview')"
                           class="mt-1.5 block w-full text-sm text-[#646B8A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#E0EEFF] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-[#23238E] hover:file:bg-[#FCE2C1]">
                    <img x-show="proofPreview" x-cloak :src="proofPreview" alt="Pratinjau Bukti Pembayaran"
                         class="mt-3 max-h-52 rounded-xl border border-[#E2E7F5] object-contain">
                </div>

                {{-- Kartu Identitas Diri --}}
                <div>
                    <label for="identity_card" class="block text-sm font-semibold text-[#18184A]">
                        2. Foto Kartu Identitas Diri (KTP / SIM / Kartu Pelajar) <span class="text-xs font-normal text-[#646B8A]">(JPG/PNG, maks 2 MB)</span>
                    </label>
                    <input id="identity_card" type="file" name="identity_card" accept="image/png,image/jpeg" required
                           @change="previewFile($event, 'identityPreview')"
                           class="mt-1.5 block w-full text-sm text-[#646B8A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#E0EEFF] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-[#23238E] hover:file:bg-[#FCE2C1]">
                    <img x-show="identityPreview" x-cloak :src="identityPreview" alt="Pratinjau Kartu Identitas"
                         class="mt-3 max-h-52 rounded-xl border border-[#E2E7F5] object-contain">
                </div>

                {{-- Kebijakan Privasi --}}
                <div class="rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] p-3.5">
                    <label class="flex items-start gap-2.5 cursor-pointer text-xs leading-relaxed text-[#18184A]">
                        <input type="checkbox" name="privacy_policy" value="1" required {{ old('privacy_policy') ? 'checked' : '' }}
                               class="mt-0.5 h-4 w-4 rounded border-[#E2E7F5] text-[#23238E] focus:ring-[#3C84D8]">
                        <span>
                            Saya menyatakan bahwa data identitas dan bukti pembayaran yang saya unggah adalah benar, serta menyetujui
                            <a href="{{ route('privacy', ['order' => $order->id]) }}" class="font-semibold text-[#3C84D8] underline hover:text-[#23238E]">Kebijakan Privasi EVENTRA</a>
                            terkait verifikasi tiket konser.
                        </span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#23238E] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">
                    Kirim Bukti Pembayaran &amp; Identitas
                </button>
            </form>
        </div>

        <a href="{{ route('orders.index') }}" class="mt-6 inline-block text-sm font-medium text-[#3C84D8] hover:underline">Bayar nanti, lihat Pesanan Saya</a>
    </div>
</x-eventra-layout>
