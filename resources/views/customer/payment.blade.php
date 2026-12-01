@php $qris = $order->concert->organizer->qris_image ?? null; @endphp
<x-eventra-layout title="Pembayaran">
    <div class="mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold tracking-tight text-[#23238E]">Pembayaran pesanan {{ $order->order_code }}</h1>
        <p class="mt-1 text-[#646B8A]">{{ $order->concert->title }}</p>

        <div class="mt-6 rounded-lg border border-[#FCE2C1] bg-[#FCE2C1]/40 p-4 text-sm"
             x-data="{
                 end: new Date('{{ $order->expires_at->toIso8601String() }}'),
                 left: '',
                 tick() {
                     const s = Math.max(0, Math.floor((this.end - new Date()) / 1000));
                     this.left = [Math.floor(s / 3600), Math.floor(s % 3600 / 60), s % 60].map(n => String(n).padStart(2, '0')).join(':');
                 }
             }" x-init="tick(); setInterval(() => tick(), 1000)">
            Selesaikan pembayaran sebelum <strong>{{ $order->expires_at->format('d M Y, H:i') }}</strong>
            (sisa waktu <strong x-text="left"></strong>). Lewat batas ini pesanan dibatalkan otomatis.
        </div>

        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm text-center">
            <p class="text-sm text-[#646B8A]">Total yang harus dibayar</p>
            <p class="text-3xl font-bold text-[#23238E]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

            @if ($qris)
                <img src="{{ asset('storage/' . $qris) }}" alt="QRIS penyelenggara" class="mx-auto mt-5 w-64 rounded border border-[#E2E7F5]">
                <p class="mt-3 text-sm text-[#646B8A]">Pindai QRIS milik penyelenggara di atas menggunakan aplikasi pembayaran pilihanmu.</p>
            @else
                <p class="mt-5 rounded bg-[#F6F8FC] p-4 text-sm text-[#646B8A]">QRIS penyelenggara belum tersedia. Hubungi penyelenggara konser.</p>
            @endif
        </div>

        <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-sm">
            <h2 class="font-semibold">Unggah bukti pembayaran</h2>
            <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                @csrf
                <input type="file" name="payment_proof" accept="image/png,image/jpeg" required class="block w-full text-sm">
                @error('payment_proof')<p class="text-sm text-[#BE123C]">{{ $message }}</p>@enderror
                <button class="rounded bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Kirim bukti pembayaran</button>
            </form>
        </div>

        <a href="{{ route('orders.index') }}" class="mt-6 inline-block text-sm text-[#3C84D8] hover:underline">Bayar nanti, lihat Pesanan Saya</a>
    </div>
</x-eventra-layout>
