<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'booking_id',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_transfer',
        'status'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
