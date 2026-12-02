@role('customer')
    <nav aria-label="Menu Profil Customer" class="inline-flex flex-wrap items-center gap-1 rounded-full border border-[#E2E7F5] bg-white p-1 shadow-sm">
        <a href="{{ route('profile.edit') }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150 {{ request()->routeIs('profile.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
            Profil Saya
        </a>
        <a href="{{ route('customer.dashboard') }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150 {{ request()->routeIs('customer.dashboard', 'tickets.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
            Tiket Saya
        </a>
        <a href="{{ route('orders.index') }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition-all duration-150 {{ request()->routeIs('orders.*') ? 'bg-[#23238E] text-white shadow-sm' : 'text-[#646B8A] hover:bg-[#F6F8FC] hover:text-[#23238E]' }}">
            Riwayat Pesanan
        </a>
    </nav>
@endrole
