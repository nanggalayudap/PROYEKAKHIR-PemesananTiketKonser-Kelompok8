<section
    x-data="{
        active: 0,
        total: 3,
        paused: false,
        timer: null,
        start() {
            this.timer = setInterval(() => {
                if (!this.paused) {
                    this.active = (this.active + 1) % this.total;
                }
            }, 5000);
        },
        prev() { this.active = (this.active - 1 + this.total) % this.total; },
        next() { this.active = (this.active + 1) % this.total; }
    }"
    x-init="start()"
    @mouseenter="paused = true"
    @mouseleave="paused = false"
    class="relative mb-10 w-full overflow-hidden rounded-2xl border border-[#E2E7F5] bg-[#F6F8FC] shadow-sm"
>
    {{-- Slides Track --}}
    <div
        class="flex transition-transform duration-500 ease-out"
        :style="`transform: translateX(-${active * 100}%)`"
    >
        {{-- Slide 1: Exploration --}}
        <a href="#daftar-konser" class="block w-full shrink-0">
            <img
                src="{{ asset('images/banner/banner-1 (1).svg') }}"
                alt="Eventra - Temukan Konser Favoritmu"
                class="block h-auto w-full"
            >
        </a>

        {{-- Slide 2: Transaction --}}
        <a href="{{ route('concerts.index') }}" class="block w-full shrink-0">
            <img
                src="{{ asset('images/banner/banner-2 (1).svg') }}"
                alt="Eventra - Pesan Cepat, QR Langsung Siap"
                class="block h-auto w-full"
            >
        </a>

        {{-- Slide 3: Experience --}}
        <a href="{{ route('concerts.index') }}" class="block w-full shrink-0">
            <img
                src="{{ asset('images/banner/banner-3 (1).svg') }}"
                alt="Eventra - Nikmati Energi Panggung Terbaik"
                class="block h-auto w-full"
            >
        </a>
    </div>

    {{-- Indicator Dots --}}
    <div class="absolute bottom-3.5 left-1/2 flex -translate-x-1/2 items-center gap-2 rounded-full bg-white/80 px-3 py-1.5 backdrop-blur-sm">
        <template x-for="i in total" :key="i">
            <button
                type="button"
                @click.prevent="active = i - 1"
                :aria-label="'Slide ' + i"
                :class="active === (i - 1) ? 'w-6 bg-[#23238E]' : 'w-2 bg-[#646B8A]/40 hover:bg-[#3C84D8]'"
                class="h-2 rounded-full transition-all duration-200"
            ></button>
        </template>
    </div>
</section>
