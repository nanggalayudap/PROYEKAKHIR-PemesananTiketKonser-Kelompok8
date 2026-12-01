@php $minPrice = $concert->ticketTypes->min('price'); @endphp
<a href="{{ route('concerts.show', $concert) }}"
   class="group flex flex-col overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-[#3C84D8] hover:shadow-md">
    <div class="overflow-hidden">
        @if ($concert->banner)
            <img src="{{ asset('storage/' . $concert->banner) }}" alt="{{ $concert->title }}"
                 class="h-44 w-full object-cover transition-transform duration-300 group-hover:scale-105">
        @else
            <div class="flex h-44 items-center justify-center bg-[#23238E] px-4 text-center text-lg font-semibold text-white transition-colors duration-200 group-hover:bg-[#3C84D8]">
                {{ $concert->title }}
            </div>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-semibold text-[#18184A] transition-colors group-hover:text-[#23238E]">{{ $concert->title }}</h3>
            @if ($concert->genre)
                <span class="shrink-0 rounded-full bg-[#FCE2C1]/70 px-2.5 py-0.5 text-[11px] font-semibold text-[#9A4D00]">{{ $concert->genre }}</span>
            @endif
        </div>
        <p class="mt-1 text-sm text-[#646B8A] line-clamp-1">{{ $concert->lineup }}</p>
        <p class="mt-3 text-sm text-[#18184A]">{{ $concert->event_date->format('d M Y, H:i') }} &middot; {{ $concert->city }}</p>
        @if ($minPrice !== null)
            <p class="mt-1 text-sm font-semibold text-[#23238E]">Mulai Rp {{ number_format($minPrice, 0, ',', '.') }}</p>
        @endif
        <span class="mt-auto pt-3 inline-flex items-center gap-1 text-sm font-semibold text-[#3C84D8] transition-all duration-200 group-hover:gap-2 group-hover:text-[#23238E]">
            Lihat Detail <span aria-hidden="true">&rarr;</span>
        </span>
    </div>
</a>
