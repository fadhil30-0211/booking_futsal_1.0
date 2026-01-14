@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-receipt"></i> Detail Booking</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Informasi Pelanggan</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="120">Nama</td>
                                    <td>: {{ $booking->user->name }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>: {{ $booking->user->email }}</td>
                                </tr>
                                <tr>
                                    <td>No. Telepon</td>
                                    <td>: {{ $booking->user->no_telepon ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Informasi Lapangan</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="120">Lapangan</td>
                                    <td>: {{ $booking->lapangan->nama_lapangan }}</td>
                                </tr>
                                <tr>
                                    <td>Tipe</td>
                                    <td>: {{ $booking->lapangan->tipe }}</td>
                                </tr>
                                <tr>
                                    <td>Harga/Jam</td>
                                    <td>: Rp {{ number_format($booking->lapangan->harga_per_jam, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-muted">Detail Booking</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="200">Tanggal Booking</td>
                                    <td>: {{ $booking->tanggal_booking->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Waktu</td>
                                    <td>: {{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</td>
                                </tr>
                                <tr>
                                    <td>Durasi</td>
                                    <td>: {{ $booking->durasi }} jam</td>
                                </tr>
                                <tr>
                                    <td>Total Harga</td>
                                    <td>: <strong class="text-primary">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Status Booking</td>
                                    <td>:
                                        <span class="badge bg-{{
                                            $booking->status_booking == 'confirmed' ? 'success' :
                                            ($booking->status_booking == 'pending' ? 'warning' :
                                            ($booking->status_booking == 'completed' ? 'info' : 'danger'))
                                        }}">
                                            {{ ucfirst($booking->status_booking) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status Pembayaran</td>
                                    <td>:
                                        <span class="badge bg-{{
                                            $booking->status_pembayaran == 'lunas' ? 'success' :
                                            ($booking->status_pembayaran == 'dp' ? 'warning' : 'secondary')
                                        }}">
                                            {{ ucfirst(str_replace('_', ' ', $booking->status_pembayaran)) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($booking->catatan)
                                <tr>
                                    <td>Catatan</td>
                                    <td>: {{ $booking->catatan }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($booking->pembayaran)
                    <hr>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-muted">Informasi Pembayaran</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="200">Metode Pembayaran</td>
                                    <td>: {{ ucfirst($booking->pembayaran->metode_pembayaran) }}</td>
                                </tr>
                                <tr>
                                    <td>Jumlah Dibayar</td>
                                    <td>: Rp {{ number_format($booking->pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Status Verifikasi</td>
                                    <td>:
                                        <span class="badge bg-{{
                                            $booking->pembayaran->status == 'verified' ? 'success' :
                                            ($booking->pembayaran->status == 'pending' ? 'warning' : 'danger')
                                        }}">
                                            {{ ucfirst($booking->pembayaran->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($booking->pembayaran->bukti_transfer)
                                <tr>
                                    <td>Bukti Transfer</td>
                                    <td>:
                                        <a href="{{ asset('storage/' . $booking->pembayaran->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-info">
                                            <i class="fas fa-image"></i> Lihat Bukti
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            @if(Auth::user()->isAdmin() && $booking->pembayaran->status == 'pending')
                            <div class="mt-3">
                                <form action="{{ route('pembayaran.verify', $booking->pembayaran->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pembayaran ini?')">
                                        <i class="fas fa-check"></i> Verifikasi
                                    </button>
                                </form>
                                <form action="{{ route('pembayaran.reject', $booking->pembayaran->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak pembayaran ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                    @if($booking->status_pembayaran == 'belum_bayar' && !Auth::user()->isAdmin())
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Silakan lakukan pembayaran untuk mengonfirmasi booking Anda.
                    </div>
                    <div class="text-center">
                        <a href="{{ route('pembayaran.create', $booking->id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-money-bill"></i> Bayar Sekarang
                        </a>
                    </div>
                    @endif
                    @endif

                    @if(Auth::user()->isAdmin() && $booking->status_booking == 'pending')
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted">Update Status Booking</h6>
                            <form action="{{ route('booking.updateStatus', $booking->id) }}" method="POST">
                                @csrf
                                <div class="input-group">
                                    <select name="status_booking" class="form-select" required>
                                        <option value="pending" {{ $booking->status_booking == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $booking->status_booking == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="completed" {{ $booking->status_booking == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $booking->status_booking == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('booking.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>


                    @if(!Auth::user()->isAdmin() && $booking->status_booking == 'pending')
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="fas fa-ban"></i> Batalkan Booking
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cancel -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pembatalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin membatalkan booking ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                <form action="{{ route('booking.cancel', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
