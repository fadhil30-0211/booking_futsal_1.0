@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Data Lapangan</h2>
                <a href="{{ route('lapangan.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Lapangan
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        @forelse($lapangans as $lapangan)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($lapangan->foto)
                <img src="{{ asset('storage/' . $lapangan->foto) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-futbol fa-4x text-white"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $lapangan->nama_lapangan }}</h5>
                    <p class="card-text">
                        <span class="badge bg-info">{{ $lapangan->tipe }}</span>
                        <span class="badge bg-{{ $lapangan->status == 'tersedia' ? 'success' : 'danger' }}">
                            {{ ucfirst($lapangan->status) }}
                        </span>
                    </p>
                    <p class="card-text">{{ Str::limit($lapangan->deskripsi, 100) }}</p>
                    <h6 class="text-primary">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</h6>
                </div>
                <div class="card-footer bg-white">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('lapangan.show', $lapangan->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('lapangan.edit', $lapangan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('lapangan.destroy', $lapangan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                Belum ada data lapangan. <a href="{{ route('lapangan.create') }}">Tambah sekarang</a>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
