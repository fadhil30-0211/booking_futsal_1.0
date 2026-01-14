<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Cek ketersediaan lapangan
    public function isAvailable($tanggal, $jam_mulai, $jam_selesai)
    {
        return !$this->bookings()
            ->where('tanggal_booking', $tanggal)
            ->where('status_booking', '!=', 'cancelled')
            ->where(function($query) use ($jam_mulai, $jam_selesai) {
                $query->whereBetween('jam_mulai', [$jam_mulai, $jam_selesai])
                      ->orWhereBetween('jam_selesai', [$jam_mulai, $jam_selesai])
                      ->orWhere(function($q) use ($jam_mulai, $jam_selesai) {
                          $q->where('jam_mulai', '<=', $jam_mulai)
                            ->where('jam_selesai', '>=', $jam_selesai);
                      });
            })
            ->exists();
    }
}
