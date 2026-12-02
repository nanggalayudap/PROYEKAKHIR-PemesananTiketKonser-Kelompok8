@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E2E7F5] text-[#18184A] bg-[#F6F8FC]/60 focus:bg-white focus:border-[#3C84D8] focus:ring-[#F5A4E3] rounded-xl shadow-sm']) }}>
