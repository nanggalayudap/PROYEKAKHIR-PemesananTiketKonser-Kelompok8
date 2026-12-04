@php
    $types = $concert->ticketTypes->map(fn ($t) => [
        'id'    => $t->id,
        'name'  => $t->name,
        'price' => (float) $t->price,
        'quota' => $t->quota,
        'max'   => max(1, min($t->max_per_order, $t->quota)),
    ])->values()->all();
    $firstAvailable = collect($types)->firstWhere('quota', '>', 0)['id'] ?? 0;
@endphp
<x-eventra-layout :title="$concert->title">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-[#3C84D8] hover:underline">Kembali ke katalog</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3 lg:gap-8">
        <div class="min-w-0 lg:col-span-2">
            @if ($concert->bannerUrl())
                <img src="{{ $concert->bannerUrl() }}" alt="{{ $concert->title }}" class="h-56 w-full rounded-2xl object-cover sm:h-72">
            @else
                <div class="flex h-56 items-center justify-center rounded-2xl bg-[#23238E] px-6 text-center text-2xl font-bold text-white sm:h-72 sm:text-3xl">{{ $concert->title }}</div>
            @endif

            <h1 class="mt-6 text-2xl font-bold tracking-tight text-[#18184A] sm:text-3xl">{{ $concert->title }}</h1>
            <dl class="mt-4 grid gap-3 rounded-2xl border border-[#E2E7F5] bg-white p-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs uppercase tracking-wider text-[#646B8A]">Jadwal</dt><dd class="mt-0.5 font-semibold text-[#18184A]">{{ $concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                <div><dt class="text-xs uppercase tracking-wider text-[#646B8A]">Lokasi</dt><dd class="mt-0.5 font-semibold text-[#18184A]">{{ $concert->venue }}, {{ $concert->city }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs uppercase tracking-wider text-[#646B8A]">Pengisi acara</dt><dd class="mt-0.5 font-semibold text-[#18184A]">{{ $concert->lineup }}</dd></div>
            </dl>

            <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5">
                <h2 class="text-base font-bold text-[#23238E]">Deskripsi Acara</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#18184A] sm:text-base">{{ $concert->description }}</p>
            </div>

            {{-- Syarat & Ketentuan Acara --}}
            <div class="mt-6 rounded-2xl border border-[#E2E7F5] bg-white p-5">
                <h2 class="text-base font-bold text-[#23238E]">Syarat &amp; Ketentuan</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-relaxed text-[#646B8A]">
                    @foreach ($concert->termsList() as $term)
                        <li>{{ $term }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <aside class="h-fit rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm lg:sticky lg:top-24">
            <h2 class="text-lg font-bold text-[#23238E]">Pilih tiket</h2>

            @if ($errors->any())
                <div class="mt-3 rounded-xl bg-[#FFE4E6] p-3 text-sm text-[#BE123C]">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            @guest
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($concert->ticketTypes as $t)
                        <li class="flex items-center justify-between gap-2 rounded-xl border border-[#E2E7F5] px-3 py-2.5">
                            <span>{{ $t->name }} <span class="text-[#646B8A]">(sisa {{ $t->quota }})</span></span>
                            <span class="shrink-0 font-semibold">Rp {{ number_format($t->price, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('login') }}" class="mt-5 flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#23238E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#3C84D8]">Login untuk memesan</a>
                <p class="mt-2 text-center text-xs text-[#646B8A]">Belum punya akun? <a href="{{ route('register') }}" class="text-[#3C84D8] underline">Daftar</a></p>
            @else
                @if (! auth()->user()->hasRole('customer'))
                    <p class="mt-4 text-sm text-[#646B8A]">Hanya akun customer yang dapat memesan tiket.</p>
                @elseif (! auth()->user()->isProfileComplete())
                    <div class="mt-4 rounded-xl border border-[#F59E0B]/40 bg-[#FCE2C1]/50 p-4 text-sm text-[#9A4D00]">
                        <p class="font-bold">Profil Belum Lengkap</p>
                        <p class="mt-1 text-xs leading-relaxed">
                            Lengkapi nama lengkap, nomor WhatsApp aktif (10–15 digit), serta tipe &amp; nomor identitas di profil Anda terlebih dahulu sebelum memesan tiket.
                        </p>
                        <a href="{{ route('profile.edit', ['redirect_to' => route('concerts.show', $concert)]) }}"
                           class="mt-3 flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#23238E] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#3C84D8]">
                            Lengkapi Profil Sekarang
                        </a>
                    </div>
                @elseif ($firstAvailable === 0)
                    <p class="mt-4 rounded-xl bg-[#F6F8FC] p-3 text-sm">Semua tiket untuk konser ini sudah habis.</p>
                @else
                    <form method="POST" action="{{ route('checkout.store', $concert) }}"
                          data-confirm="Pastikan nama pemegang tiket sudah sesuai identitas asli (KTP/SIM/Paspor) dan Anda telah menyetujui Syarat & Ketentuan acara."
                          data-confirm-title="Konfirmasi Pemesanan Tiket"
                          data-confirm-btn="Ya, Pesan Sekarang"
                          :data-confirm-summary="(type ? type.name : '') + ' × ' + qty + ' tiket — Total ' + rupiah(total)"
                          x-data="{
                              types: @js($types),
                              typeId: {{ $firstAvailable }},
                              qty: 1,
                              agreeTerms: {{ old('agree_terms') ? 'true' : 'false' }},
                              get type() { return this.types.find(t => t.id == this.typeId); },
                              get total() { return this.type ? this.type.price * this.qty : 0; },
                              rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
                          }" class="mt-4 space-y-4">
                        @csrf
                        <div class="space-y-2">
                            <template x-for="t in types" :key="t.id">
                                <label class="flex min-h-[44px] cursor-pointer items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-sm"
                                       :class="t.quota === 0 ? 'cursor-not-allowed opacity-50' : (typeId == t.id ? 'border-[#23238E] bg-[#E0EEFF]' : 'border-[#E2E7F5]')">
                                    <span class="flex items-center gap-2">
                                        <input type="radio" name="ticket_type_id" :value="t.id" x-model="typeId" :disabled="t.quota === 0" @change="qty = 1" class="text-[#3C84D8] focus:ring-[#F5A4E3]">
                                        <span><span x-text="t.name"></span>
                                            <span class="text-[#646B8A]" x-text="t.quota === 0 ? '(habis)' : '(sisa ' + t.quota + ')'"></span></span>
                                    </span>
                                    <span class="shrink-0 font-semibold" x-text="rupiah(t.price)"></span>
                                </label>
                            </template>
                        </div>

                        <div>
                            <label class="text-sm text-[#646B8A]">Jumlah tiket (maks. <span x-text="type.max"></span>)</label>
                            <select x-model.number="qty" class="mt-1 min-h-[44px] w-full rounded-xl border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3]">
                                <template x-for="n in type.max" :key="n"><option :value="n" x-text="n"></option></template>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <p class="text-sm text-[#646B8A]">Nama pemegang tiket</p>
                            <template x-for="i in qty" :key="i">
                                <div>
                                    <input type="text" name="attendees[]" required minlength="2" maxlength="100" pattern="^[^\d]+$"
                                           title="Nama pemegang tiket tidak boleh mengandung angka"
                                           :placeholder="'Nama pemegang tiket ' + i"
                                           @input="$el.setCustomValidity(/\d/.test($el.value) ? 'Nama pemegang tiket tidak boleh mengandung angka.' : '')"
                                           class="min-h-[44px] w-full rounded-xl border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3]">
                                </div>
                            </template>
                        </div>

                        <label class="flex items-start gap-2.5 rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] p-3 text-xs leading-relaxed text-[#18184A] cursor-pointer">
                            <input type="checkbox" name="agree_terms" value="1" x-model="agreeTerms" required class="mt-0.5 h-4 w-4 rounded border-[#E2E7F5] text-[#23238E] focus:ring-[#3C84D8]">
                            <span>Saya telah membaca dan menyetujui <strong>Syarat &amp; Ketentuan</strong> acara ini.</span>
                        </label>

                        <div class="flex justify-between border-t border-[#E2E7F5] pt-3 text-sm">
                            <span>Total</span><span class="font-bold text-[#23238E]" x-text="rupiah(total)"></span>
                        </div>
                        <button type="submit" :disabled="!agreeTerms" :class="!agreeTerms ? 'opacity-60 cursor-not-allowed' : 'hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow'" class="min-h-[44px] w-full rounded-xl bg-[#23238E] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-150">Pesan sekarang</button>
                        <p class="text-xs text-[#646B8A]">Pesanan harus dibayar dalam 15 menit, jika tidak akan dibatalkan otomatis.</p>
                    </form>
                @endif
            @endguest
        </aside>
    </div>
</x-eventra-layout>
