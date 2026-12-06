@php
    $warna = ['diproses' => 'warning', 'dikirim' => 'info', 'selesai' => 'success', 'dibatalkan' => 'danger'][$status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $warna }}">{{ ucfirst($status) }}</span>