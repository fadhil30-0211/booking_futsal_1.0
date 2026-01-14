@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-money-bill-wave"></i> Pembayaran Booking</h5>
                </div>
                <div class="card-body">
                    <!-- Detail Booking -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading">Detail Booking</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="150">Lapangan</td>
                                <td>: {{ $booking->lapangan->nama_lapangan }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>: {{ $booking->tanggal_booking->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td>Waktu</td>
                                <td>: {{ $booking->jam_mulai }} - {{ $booking->jam_selesai }} ({{ $booking->durasi }} jam)</td>
                            </tr>
                            <tr>
                                <td><strong>Total Bayar</strong></td>
                                <td>: <strong class="text-danger">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></td>
                            </tr>
                        </table>
                    </div>

                    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select @error('metode_pembayaran') is-invalid @enderror" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="cash">Cash (Bayar di Tempat)</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="e-wallet">E-Wallet (GoPay/OVO/Dana)</option>
                            </select>
                            @error('metode_pembayaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="infoTransfer" style="display:none;" class="alert alert-warning">
                            <h6>Informasi Rekening</h6>
                            <p class="mb-1"><strong>Bank BCA</strong><br>
                            No. Rek: 1234567890<br>
                            a.n. Futsal Arena</p>
                            <hr>
                            <p class="mb-1"><strong>Bank Mandiri</strong><br>
                            No. Rek: 0987654321<br>
                            a.n. Futsal Arena</p>
                        </div>

                        <div id="infoEwallet" style="display:none;" class="alert alert-info">
                            <h6>Informasi E-Wallet</h6>
                            <p class="mb-0"><strong>GoPay/OVO/Dana:</strong> 081234567890 (a.n. Futsal Arena)</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pembayaran</label>
                            <select name="jumlah_bayar" class="form-select @error('jumlah_bayar') is-invalid @enderror" required>
                                <option value="">-- Pilih Jumlah --</option>
                                <option value="{{ $booking->total_harga * 0.5 }}">DP 50% - Rp {{ number_format($booking->total_harga * 0.5, 0, ',', '.') }}</option>
                                <option value="{{ $booking->total_harga }}">Lunas - Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</option>
                            </select>
                            @error('jumlah_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="buktiTransferDiv" style="display:none;">
                            <label class="form-label">Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control @error('bukti_transfer') is-invalid @enderror" accept="image/*">
                            @error('bukti_transfer')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Upload screenshot/foto bukti transfer. Format: JPG, PNG (Max: 2MB)</small>
                        </div>

                        <div class="alert alert-success">
                            <i class="fas fa-info-circle"></i>
                            <strong>Catatan:</strong> Setelah melakukan pembayaran, admin akan memverifikasi dalam waktu maksimal 1x24 jam.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('booking.show', $booking->id) }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i> Kirim Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('metode_pembayaran').addEventListener('change', function() {
    const metode = this.value;
    const infoTransfer = document.getElementById('infoTransfer');
    const infoEwallet = document.getElementById('infoEwallet');
    const buktiDiv = document.getElementById('buktiTransferDiv');

    // Hide all
    infoTransfer.style.display = 'none';
    infoEwallet.style.display = 'none';
    buktiDiv.style.display = 'none';

    // Show based on selection
    if (metode === 'transfer') {
        infoTransfer.style.display = 'block';
        buktiDiv.style.display = 'block';
    } else if (metode === 'e-wallet') {
        infoEwallet.style.display = 'block';
        buktiDiv.style.display = 'block';
    }
});
</script>
@endpush
@endsection
