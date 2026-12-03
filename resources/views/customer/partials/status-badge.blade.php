@php
    $map = [
        'pending'              => ['Menunggu', 'Menunggu pembayaran sebelum batas waktu berakhir', 'bg-[#FCE2C1] text-[#9A4D00]'],
        'waiting_verification' => ['Verifikasi', 'Menunggu verifikasi pembayaran', 'bg-[#E0EEFF] text-[#23238E]'],
        'paid'                 => ['Lunas', 'Pembayaran lunas dan E-Ticket sudah terbit', 'bg-[#DCFCE7] text-[#15803D]'],
        'rejected'             => ['Ditolak', 'Pembayaran atau pesanan ditolak', 'bg-[#FFE4E6] text-[#BE123C]'],
        'expired'              => ['Kedaluwarsa', 'Batas waktu pembayaran telah berakhir', 'bg-[#FFE4E6] text-[#BE123C]'],
        'cancelled'            => ['Batal', 'Pesanan dibatalkan', 'bg-[#F6F8FC] text-[#646B8A]'],
    ];
    [$label, $tooltip, $class] = $map[$status] ?? [$status, $status, 'bg-[#F6F8FC] text-[#646B8A]'];
@endphp
<span title="{{ $tooltip }}" class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $class }}">{{ $label }}</span>
