<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            $bookings = Booking::with(['user', 'lapangan'])->latest()->get();
        } else {
            $bookings = Auth::user()->bookings()->with('lapangan')->latest()->get();
        }

        return view('booking.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lapangans = Lapangan::where('status', 'tersedia')->get();
        return view('booking.create', compact('lapangans'));
    }

    /**
     * Cek ketersediaan lapangan via AJAX.
     */
    public function checkAvailability(Request $request)
    {
        $lapangan = Lapangan::find($request->lapangan_id);
        $tanggal = $request->tanggal_booking;
        $jam_mulai = $request->jam_mulai;
        $jam_selesai = $request->jam_selesai;

        $isAvailable = $lapangan->isAvailable($tanggal, $jam_mulai, $jam_selesai);

        return response()->json([
            'available' => $isAvailable,
            'message' => $isAvailable ? 'Jadwal tersedia!' : 'Jadwal sudah dibooking!'
        ]);
    }

    /**
     * Store a newly created booking.
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'catatan' => 'nullable|string'
        ], [
            'required' => ':attribute wajib diisi!',
            'after_or_equal' => 'Tanggal booking minimal hari ini!',
            'after' => 'Jam selesai harus lebih dari jam mulai!'
        ]);

        $lapangan = Lapangan::find($request->lapangan_id);

        // Hitung durasi dan total harga
        $jam_mulai = Carbon::parse($request->jam_mulai);
        $jam_selesai = Carbon::parse($request->jam_selesai);
        $durasi = $jam_selesai->diffInHours($jam_mulai);
        $total_harga = $durasi * $lapangan->harga_per_jam;

        // Cek ketersediaan
        if (! $lapangan->isAvailable($request->tanggal_booking, $request->jam_mulai, $request->jam_selesai)) {
            return back()->with('error', 'Jadwal yang dipilih sudah dibooking!');
        }

        Booking::create([
            'user_id' => Auth::id(),
            'lapangan_id' => $request->lapangan_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'durasi' => $durasi,
            'total_harga' => $total_harga,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('booking.index')
            ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        if (!Auth::user()->isAdmin() && $booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('booking.show', compact('booking'));
    }

    /**
     * Update booking status (admin only).
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status_booking' => 'required|in:pending,confirmed,cancelled,completed'
        ]);

        $booking->update([
            'status_booking' => $request->status_booking
        ]);

        return back()->with('success', 'Status booking berhasil diperbarui!');
    }

    /**
     * Cancel booking (user).
     */
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->update([
            'status_booking' => 'cancelled'
        ]);

        return back()->with('success', 'Booking berhasil dibatalkan!');
    }

    /**
     * Remove booking from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('booking.index')
            ->with('success', 'Booking berhasil dihapus!');
    }
}
