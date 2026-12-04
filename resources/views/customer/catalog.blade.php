<x-eventra-layout title="Daftar Konser">
    <h1 class="text-2xl font-bold tracking-tight text-[#23238E] sm:text-3xl">Daftar Konser</h1>

    @if ($errors->any())
        <div class="mt-4 rounded bg-[#FFE4E6] p-3 text-sm text-[#BE123C]">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('concerts.index') }}" class="mt-6 flex flex-col gap-2 sm:flex-row">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul konser atau nama artis"
               class="w-full rounded border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3]">
        <button type="submit" class="rounded bg-[#23238E] px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:bg-[#3C84D8] hover:shadow">Cari</button>
        <select name="city" onchange="this.form.submit()"
                class="rounded border-[#E2E7F5] text-sm focus:border-[#3C84D8] focus:ring-[#F5A4E3] sm:w-48">
            <option value="">Semua kota</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
            @endforeach
        </select>
    </form>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:mt-8 sm:gap-5 lg:grid-cols-4 lg:gap-6">
        @forelse ($concerts as $concert)
            @include('customer.partials.concert-card', ['concert' => $concert])
        @empty
            <p class="col-span-full rounded border border-dashed border-[#E2E7F5] p-8 text-center text-[#646B8A]">Belum ada konser yang cocok dengan pencarianmu.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $concerts->links() }}</div>
</x-eventra-layout>