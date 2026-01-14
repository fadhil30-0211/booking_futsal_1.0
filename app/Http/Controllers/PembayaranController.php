<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    /**
     * Simpan data pembayaran baru.
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:cash,transfer,e-wallet',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'required' => ':attribute wajib diisi!',
            'numeric' => ':attribute harus berupa angka!',
            'image' => 'Bukti transfer harus berupa gambar!',
            'mimes' => 'Format gambar harus jpeg, png, atau jpg!',
            'max' => 'Ukuran file maksimal 2MB!'
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $validasi['bukti_transfer'] = $request->file('bukti_transfer')
                ->store('pembayaran', 'public');
        }

        $pembayaran = Pembayaran::create($validasi);

        // Update status pembayaran booking
        $booking = Booking::find($request->booking_id);
        if ($validasi['jumlah_bayar'] >= $booking->total_harga) {
            $booking->update(['status_pembayaran' => 'lunas']);
        } else {
            $booking->update(['status_pembayaran' => 'dp']);
        }

        return redirect()->route('booking.show', $request->booking_id)
            ->with('success', 'Pembayaran berhasil diupload!');
    }

    /**
     * Verifikasi pembayaran (admin).
     */
    public function verify(Pembayaran $pembayaran)
    {
        $pembayaran->update(['status' => 'verified']);

        $booking = $pembayaran->booking;
        $booking->update(['status_booking' => 'confirmed']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi!');
    }

    /**
     * Tolak pembayaran (admin).
     */
    public function reject(Pembayaran $pembayaran)
    {
        $pembayaran->update(['status' => 'rejected']);

        return back()->with('success', 'Pembayaran ditolak!');
    }
}
