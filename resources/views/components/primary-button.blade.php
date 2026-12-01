<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#23238E] border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-[#3C84D8] focus:bg-[#3C84D8] active:bg-[#18184A] focus:outline-none focus:ring-2 focus:ring-[#3C84D8] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
