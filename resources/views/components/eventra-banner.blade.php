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
        <a href="#daftar-konser" class="block w-full shrink-0" style="background: linear-gradient(90deg, #F6F8FC 50%, #FCE2C1 50%);">
            <img
                src="{{ asset('images/banner/Gemini_Generated_Image_gdxdtfgdxdtfgdxd (2).jpg') }}"
                alt="Eventra - Cari & Jelajahi Konser Favoritmu"
                class="mx-auto block h-[220px] w-auto object-contain sm:h-[300px] md:h-[380px]"
            >
        </a>

        {{-- Slide 2: Transaction --}}
        <a href="{{ route('concerts.index') }}" class="block w-full shrink-0" style="background: linear-gradient(90deg, #F6F8FC 50%, #FCE2C1 50%);">
            <img
                src="{{ asset('images/banner/Gemini_Generated_Image_gdxdtfgdxdtfgdxd (1).jpg') }}"
                alt="Eventra - Pesan Tiket Resmi & Aman"
                class="mx-auto block h-[220px] w-auto object-contain sm:h-[300px] md:h-[380px]"
            >
        </a>

        {{-- Slide 3: Experience --}}
        <a href="{{ route('concerts.index') }}" class="block w-full shrink-0" style="background: linear-gradient(90deg, #F6F8FC 50%, #FCE2C1 50%);">
            <img
                src="{{ asset('images/banner/Gemini_Generated_Image_gdxdtfgdxdtfgdxd.jpg') }}"
                alt="Eventra - Nikmati Serunya Konser!"
                class="mx-auto block h-[220px] w-auto object-contain sm:h-[300px] md:h-[380px]"
            >
        </a>
    </div>

    {{-- Prev / Next Buttons --}}
    <button type="button" @click.prevent="prev()" aria-label="Slide sebelumnya"
            class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full border border-[#E2E7F5] bg-white/90 p-2 text-[#23238E] shadow-sm transition hover:bg-[#23238E] hover:text-white">
        &larr;
    </button>
    <button type="button" @click.prevent="next()" aria-label="Slide berikutnya"
            class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full border border-[#E2E7F5] bg-white/90 p-2 text-[#23238E] shadow-sm transition hover:bg-[#23238E] hover:text-white">
        &rarr;
    </button>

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
