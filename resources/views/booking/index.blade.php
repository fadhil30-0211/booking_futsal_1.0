@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>{{ Auth::user()->isAdmin() ? 'Semua Booking' : 'Booking Saya' }}</h2>
                @if(!Auth::user()->isAdmin())
                <a href="{{ route('booking.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Booking Baru
                </a>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            @if(Auth::user()->isAdmin())
                            <th>Pelanggan</th>
                            @endif
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Status Booking</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $i => $booking)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            @if(Auth::user()->isAdmin())
                            <td>
                                {{ $booking->user->name }}<br>
                                <small class="text-muted">{{ $booking->user->no_telepon }}</small>
                            </td>
                            @endif
                            <td>{{ $booking->lapangan->nama_lapangan }}</td>
                            <td>{{ $booking->tanggal_booking->format('d/m/Y') }}</td>
                            <td>{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</td>
                            <td>{{ $booking->durasi }} jam</td>
                            <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{
                                    $booking->status_booking == 'confirmed' ? 'success' :
                                    ($booking->status_booking == 'pending' ? 'warning' :
                                    ($booking->status_booking == 'completed' ? 'info' : 'danger'))
                                }}">
                                    {{ ucfirst($booking->status_booking) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{
                                    $booking->status_pembayaran == 'lunas' ? 'success' :
                                    ($booking->status_pembayaran == 'dp' ? 'warning' : 'secondary')
                                }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status_pembayaran)) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('booking.show', $booking->id) }}" class="btn btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if(!Auth::user()->isAdmin() && $booking->status_booking == 'pending')
                                    <form action="{{ route('booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-warning" title="Cancel">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif

                                    @if(Auth::user()->isAdmin())
                                    <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ Auth::user()->isAdmin() ? '10' : '9' }}" class="text-center">
                                Belum ada data booking
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
