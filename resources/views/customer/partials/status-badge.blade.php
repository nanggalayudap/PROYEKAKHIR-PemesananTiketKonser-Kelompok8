@php
    $map = [
        'pending'              => ['Menunggu pembayaran', 'bg-[#FCE2C1] text-[#9A4D00]'],
        'waiting_verification' => ['Menunggu verifikasi', 'bg-[#E0EEFF] text-[#23238E]'],
        'paid'                 => ['Lunas', 'bg-[#DCFCE7] text-[#15803D]'],
        'rejected'             => ['Ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
        'expired'              => ['Kedaluwarsa', 'bg-[#FFE4E6] text-[#BE123C]'],
    ];
    [$label, $class] = $map[$status] ?? [$status, 'bg-[#F6F8FC] text-[#646B8A]'];
@endphp
<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $class }}">{{ $label }}</span>
