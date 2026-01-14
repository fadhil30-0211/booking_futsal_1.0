@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Dashboard</h2>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Lapangan</h5>
                    <h2>{{ $totalLapangan }}</h2>
                    <i class="fas fa-futbol fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Booking</h5>
                    <h2>{{ $totalBooking }}</h2>
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Pelanggan</h5>
                    <h2>{{ $totalPelanggan }}</h2>
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan Bulan Ini</h5>
                    <h2>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h2>
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Hari Ini -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Booking Hari Ini ({{ $bookingHariIni->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($bookingHariIni->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pelanggan</th>
                                    <th>Lapangan</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookingHariIni as $booking)
                                <tr>
                                    <td>{{ $booking->created_at->format('H:i') }}</td>
                                    <td>{{ $booking->user->name }}</td>
                                    <td>{{ $booking->lapangan->nama_lapangan }}</td>
                                    <td>{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</td>
                                    <td>
                                        <span class="badge bg-{{ $booking->status_booking == 'confirmed' ? 'success' : ($booking->status_booking == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($booking->status_booking) }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted text-center">Belum ada booking hari ini</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Dashboard Pelanggan -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-calendar-plus fa-5x text-primary mb-4"></i>
                    <h3>Booking Lapangan Futsal</h3>
                    <p class="text-muted mb-4">Pesan lapangan futsal dengan mudah dan cepat!</p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus"></i> Buat Booking Baru
                    </a>
                    <a href="{{ route('booking.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-list"></i> Lihat Booking Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
