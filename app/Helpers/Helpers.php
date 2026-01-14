<?php

use Carbon\Carbon;

if (!function_exists('formatTanggal')) {
    function formatTanggal($tanggal, $format = 'd-m-Y')
    {
        return Carbon::parse($tanggal)->format($format);
    }
}

if (!function_exists('getStatusBadge')) {
    function getStatusBadge($status, $tipe = 'booking')
    {
        $badges = [
            'booking' => [
                'pending' => 'warning',
                'confirmed' => 'success',
                'cancelled' => 'danger',
                'completed' => 'info'
            ],
            'pembayaran' => [
                'belum_bayar' => 'secondary',
                'dp' => 'warning',
                'lunas' => 'success'
            ]
        ];

        $color = $badges[$tipe][$status] ?? 'secondary';
        $label = ucfirst(str_replace('_', ' ', $status));

        return '<span class="badge bg-' . $color . '">' . $label . '</span>';
    }
}

if (!function_exists('hitungDurasi')) {
    function hitungDurasi($jam_mulai, $jam_selesai)
    {
        $start = Carbon::parse($jam_mulai);
        $end = Carbon::parse($jam_selesai);
        return $end->diffInHours($start);
    }
}
