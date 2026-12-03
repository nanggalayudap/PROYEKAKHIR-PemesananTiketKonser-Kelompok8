@php $minPrice = $concert->ticketTypes->min('price'); @endphp
<a href="{{ route('concerts.show', $concert) }}"
   class="group flex flex-col overflow-hidden rounded-xl border border-[#E2E7F5] bg-white shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md sm:rounded-2xl">
    <div class="overflow-hidden">
        @if ($concert->bannerUrl())
            <img src="{{ $concert->bannerUrl() }}" alt="{{ $concert->title }}"
                 class="h-28 w-full object-cover transition-transform duration-300 group-hover:scale-105 sm:h-44">
        @else
            <div class="flex h-28 items-center justify-center bg-[#23238E] px-3 text-center text-sm font-semibold text-white transition-colors duration-200 group-hover:bg-[#3C84D8] sm:h-44 sm:px-4 sm:text-lg">
                <span class="line-clamp-2">{{ $concert->title }}</span>
            </div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-2.5 sm:p-4">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-2">
            <h3 class="line-clamp-2 text-sm font-semibold leading-snug text-[#18184A] transition-colors group-hover:text-[#23238E] sm:text-base">{{ $concert->title }}</h3>
            @if ($concert->genre)
                <span class="w-fit shrink-0 rounded-full bg-[#FCE2C1]/70 px-2 py-0.5 text-[10px] font-semibold text-[#9A4D00] sm:px-2.5 sm:text-[11px]">{{ $concert->genre }}</span>
            @endif
        </div>
        <p class="mt-1 line-clamp-1 text-xs text-[#646B8A] sm:text-sm">{{ $concert->lineup }}</p>
        <p class="mt-2 line-clamp-1 text-[11px] text-[#18184A] sm:mt-3 sm:text-sm">{{ $concert->event_date->format('d M Y, H:i') }} &middot; {{ $concert->city }}</p>
        @if ($minPrice !== null)
            <p class="mt-1 text-xs font-bold text-[#23238E] sm:text-sm sm:font-semibold">Mulai Rp {{ number_format($minPrice, 0, ',', '.') }}</p>
        @endif
        <span class="mt-auto inline-flex items-center gap-1 pt-2 text-xs font-semibold text-[#3C84D8] transition-all duration-200 group-hover:gap-2 group-hover:text-[#23238E] sm:pt-3 sm:text-sm">
            Lihat Detail
        </span>
    </div>
</a>
