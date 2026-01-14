@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-futbol"></i> Detail Lapangan</h5>
                </div>
                @if($lapangan->foto)
                <img src="{{ asset('storage/' . $lapangan->foto) }}" class="card-img-top" style="max-height: 400px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h3>{{ $lapangan->nama_lapangan }}</h3>
                    <p class="mb-3">
                        <span class="badge bg-info">{{ $lapangan->tipe }}</span>
                        <span class="badge bg-{{ $lapangan->status == 'tersedia' ? 'success' : 'danger' }}">
                            {{ ucfirst($lapangan->status) }}
                        </span>
                    </p>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Harga Sewa</h6>
                            <h4 class="text-primary">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}<small class="text-muted">/jam</small></h4>
                        </div>
                    </div>

                    @if($lapangan->deskripsi)
                    <div class="mb-3">
                        <h6 class="text-muted">Deskripsi</h6>
                        <p>{{ $lapangan->deskripsi }}</p>
                    </div>
                    @endif

                    <hr>

                    <div class="mb-3">
                        <h6 class="text-muted">Informasi Tambahan</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="150">Dibuat pada</td>
                                <td>: {{ $lapangan->created_at->format('d F Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <td>Terakhir diupdate</td>
                                <td>: {{ $lapangan->updated_at->format('d F Y, H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('lapangan.edit', $lapangan->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
