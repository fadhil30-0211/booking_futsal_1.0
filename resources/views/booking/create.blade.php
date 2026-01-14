@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5>Booking Lapangan Futsal</h5>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Pilih Lapangan</label>
                            <select name="lapangan_id" id="lapangan_id" class="form-select @error('lapangan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Lapangan --</option>
                                @foreach($lapangans as $lapangan)
                                <option value="{{ $lapangan->id }}" data-harga="{{ $lapangan->harga_per_jam }}">
                                    {{ $lapangan->nama_lapangan }} ({{ $lapangan->tipe }}) - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                                </option>
                                @endforeach
                            </select>
                            @error('lapangan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Booking</label>
                            <input type="date" name="tanggal_booking" id="tanggal_booking" class="form-control @error('tanggal_booking') is-invalid @enderror" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_booking') }}" required>
                            @error('tanggal_booking')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" value="{{ old('jam_mulai') }}" required>
                                @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" value="{{ old('jam_selesai') }}" required>
                                @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="availabilityCheck" class="alert" style="display:none;"></div>

                        <div class="mb-3">
                            <label class="form-label">Estimasi Biaya</label>
                            <input type="text" id="total_harga" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Booking Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const lapanganSelect = document.getElementById('lapangan_id');
    const tanggalInput = document.getElementById('tanggal_booking');
    const jamMulaiInput = document.getElementById('jam_mulai');
    const jamSelesaiInput = document.getElementById('jam_selesai');
    const totalHargaInput = document.getElementById('total_harga');
    const submitBtn = document.getElementById('submitBtn');
    const availabilityCheck = document.getElementById('availabilityCheck');

    function hitungTotal() {
        const harga = lapanganSelect.options[lapanganSelect.selectedIndex]?.dataset.harga || 0;
        const jamMulai = jamMulaiInput.value;
        const jamSelesai = jamSelesaiInput.value;

        if (jamMulai && jamSelesai && harga) {
            const start = new Date('2000-01-01 ' + jamMulai);
            const end = new Date('2000-01-01 ' + jamSelesai);
            const durasi = (end - start) / (1000 * 60 * 60); // dalam jam

            if (durasi > 0) {
                const total = durasi * parseInt(harga);
                totalHargaInput.value = 'Rp ' + total.toLocaleString('id-ID') + ' (' + durasi + ' jam)';
            } else {
                totalHargaInput.value = 'Jam selesai harus lebih dari jam mulai';
            }
        }
    }

    function checkAvailability() {
        const lapanganId = lapanganSelect.value;
        const tanggal = tanggalInput.value;
        const jamMulai = jamMulaiInput.value;
        const jamSelesai = jamSelesaiInput.value;

        if (lapanganId && tanggal && jamMulai && jamSelesai) {
            fetch('{{ route("booking.check") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    lapangan_id: lapanganId,
                    tanggal_booking: tanggal,
                    jam_mulai: jamMulai,
                    jam_selesai: jamSelesai
                })
            })
            .then(response => response.json())
            .then(data => {
                availabilityCheck.style.display = 'block';
                if (data.available) {
                    availabilityCheck.className = 'alert alert-success';
                    availabilityCheck.textContent = '✓ ' + data.message;
                    submitBtn.disabled = false;
                } else {
                    availabilityCheck.className = 'alert alert-danger';
                    availabilityCheck.textContent = '✗ ' + data.message;
                    submitBtn.disabled = true;
                }
            });
        }
    }

    lapanganSelect.addEventListener('change', function() {
        hitungTotal();
        checkAvailability();
    });

    tanggalInput.addEventListener('change', checkAvailability);
    jamMulaiInput.addEventListener('change', function() {
        hitungTotal();
        checkAvailability();
    });
    jamSelesaiInput.addEventListener('change', function() {
        hitungTotal();
        checkAvailability();
    });
});
</script>
@endpush
@endsection
