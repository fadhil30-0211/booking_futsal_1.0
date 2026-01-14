<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\User;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLapangan = Lapangan::count();
        $totalBooking = Booking::count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();

        // Pendapatan
        $pendapatanHariIni = Booking::whereDate('created_at', Carbon::today())
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        $pendapatanBulanIni = Booking::whereMonth('created_at', Carbon::now()->month)
            ->where('status_pembayaran', 'lunas')
            ->sum('total_harga');

        // Booking hari ini
        $bookingHariIni = Booking::with(['user', 'lapangan'])
            ->whereDate('tanggal_booking', Carbon::today())
            ->latest()
            ->get();

        // Statistik booking per bulan (6 bulan terakhir)
        $bookingPerBulan = Booking::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('bulan')
            ->get();

        return view('dashboard', compact(
            'totalLapangan',
            'totalBooking',
            'totalPelanggan',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'bookingHariIni',
            'bookingPerBulan'
        ));
    }

    public function laporan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        $bookings = Booking::with(['user', 'lapangan', 'pembayaran'])
            ->whereMonth('tanggal_booking', $bulan)
            ->whereYear('tanggal_booking', $tahun)
            ->get();

        $totalPendapatan = $bookings->where('status_pembayaran', 'lunas')->sum('total_harga');

        return view('laporan.index', compact('bookings', 'totalPendapatan', 'bulan', 'tahun'));
    }
}
