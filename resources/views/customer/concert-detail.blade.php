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
    <a href="{{ route('home') }}" class="text-sm text-[#3C84D8] hover:underline">&larr; Kembali ke katalog</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            @if ($concert->banner)
                <img src="{{ asset('storage/' . $concert->banner) }}" alt="{{ $concert->title }}" class="h-72 w-full rounded-lg object-cover">
            @else
                <div class="flex h-72 items-center justify-center rounded-lg bg-[#23238E] px-6 text-center text-3xl font-bold text-white">{{ $concert->title }}</div>
            @endif

            <h1 class="mt-6 text-3xl font-bold tracking-tight">{{ $concert->title }}</h1>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-[#646B8A]">Jadwal</dt><dd class="font-medium">{{ $concert->event_date->format('d M Y, H:i') }} WIB</dd></div>
                <div><dt class="text-[#646B8A]">Lokasi</dt><dd class="font-medium">{{ $concert->venue }}, {{ $concert->city }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-[#646B8A]">Pengisi acara</dt><dd class="font-medium">{{ $concert->lineup }}</dd></div>
            </dl>
            <p class="mt-6 whitespace-pre-line leading-relaxed text-[#18184A]">{{ $concert->description }}</p>
        </div>

        <aside class="h-fit rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-[#23238E]">Pilih tiket</h2>

            @if ($errors->any())
                <div class="mt-3 rounded bg-[#FFE4E6] p-3 text-sm text-[#BE123C]">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            @guest
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($concert->ticketTypes as $t)
                        <li class="flex justify-between rounded border border-[#E2E7F5] px-3 py-2">
                            <span>{{ $t->name }} <span class="text-[#646B8A]">(sisa {{ $t->quota }})</span></span>
                            <span class="font-medium">Rp {{ number_format($t->price, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('login') }}" class="mt-5 block rounded bg-[#23238E] px-4 py-2 text-center text-sm font-medium text-white hover:bg-[#3C84D8]">Login untuk memesan</a>
                <p class="mt-2 text-center text-xs text-[#646B8A]">Belum punya akun? <a href="{{ route('register') }}" class="text-[#3C84D8] underline">Daftar</a></p>
            @else
                @if (! auth()->user()->hasRole('customer'))
                    <p class="mt-4 text-sm text-[#646B8A]">Hanya akun customer yang dapat memesan tiket.</p>
                @elseif ($firstAvailable === 0)
                    <p class="mt-4 rounded bg-[#F6F8FC] p-3 text-sm">Semua tiket untuk konser ini sudah habis.</p>
                @else
                    <form method="POST" action="{{ route('checkout.store', $concert) }}"
                          x-data="{
                              types: @js($types),
                              typeId: {{ $firstAvailable }},
                              qty: 1,
                              get type() { return this.types.find(t => t.id == this.typeId); },
                              get total() { return this.type ? this.type.price * this.qty : 0; },
                              rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
                          }" class="mt-4 space-y-4">
                        @csrf
                        <div class="space-y-2">
                            <template x-for="t in types" :key="t.id">
                                <label class="flex cursor-pointer items-center justify-between rounded border px-3 py-2 text-sm"
                                       :class="t.quota === 0 ? 'cursor-not-allowed opacity-50' : (typeId == t.id ? 'border-[#23238E] bg-[#E0EEFF]' : 'border-[#E2E7F5]')">
                                    <span class="flex items-center gap-2">
                                        <input type="radio" name="ticket_type_id" :value="t.id" x-model="typeId" :disabled="t.quota === 0" @change="qty = 1" class="text-[#3C84D8] focus:ring-[#F5A4E3]">
                                        <span><span x-text="t.name"></span>
                                            <span class="text-[#646B8A]" x-text="t.quota === 0 ? '(habis)' : '(sisa ' + t.quota + ')'"></span></span>
                                    </span>
                                    <span class="font-medium" x-text="rupiah(t.price)"></span>
                                </label>
                            </template>
                        </div>

                        <div>
                            <label class="text-sm text-[#646B8A]">Jumlah tiket (maks. <span x-text="type.max"></span>)</label>
                            <select x-model.number="qty" class="mt-1 w-full rounded border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3]">
                                <template x-for="n in type.max" :key="n"><option :value="n" x-text="n"></option></template>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <p class="text-sm text-[#646B8A]">Nama pemegang tiket</p>
                            <template x-for="i in qty" :key="i">
                                <input type="text" name="attendees[]" required maxlength="100" :placeholder="'Nama pemegang tiket ' + i"
                                       class="w-full rounded border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3]">
                            </template>
                        </div>

                        <div class="flex justify-between border-t border-[#E2E7F5] pt-3 text-sm">
                            <span>Total</span><span class="font-semibold" x-text="rupiah(total)"></span>
                        </div>
                        <button class="w-full rounded bg-[#23238E] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Pesan sekarang</button>
                        <p class="text-xs text-[#646B8A]">Pesanan harus dibayar dalam 1 jam (60 menit), jika tidak akan dibatalkan otomatis.</p>
                    </form>
                @endif
            @endguest
        </aside>
    </div>
</x-eventra-layout>
