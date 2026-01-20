@extends('layouts.app')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-list"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Aspirasi</h4>
                </div>
                <div class="card-body">
                    {{ $stats['total'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Menunggu</h4>
                </div>
                <div class="card-body">
                    {{ $stats['menunggu'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Dalam Proses</h4>
                </div>
                <div class="card-body">
                    {{ $stats['proses'] }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Selesai</h4>
                </div>
                <div class="card-body">
                    {{ $stats['selesai'] }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Status Aspirasi Saya</h4>
                <div class="card-header-action">
                    <a href="{{ route('siswa.input-aspirasi.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Aspirasi Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <form action="{{ route('siswa.aspirasi.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori" class="form-control">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->keterangan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cari</label>
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Lokasi atau keterangan..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request()->hasAny(['status', 'kategori', 'search']))
                                            <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-sync"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Foto Bukti</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aspirasis as $index => $aspirasi)
                            <tr>
                                <td>{{ $aspirasis->firstItem() + $index }}</td>
                                <td>
                                    <div class="badge badge-primary">
                                        {{ $aspirasi->kategori->keterangan ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $aspirasi->inputAspirasi->lokasi ?? '-' }}</td>
                                <td>
                                    @if($aspirasi->inputAspirasi && $aspirasi->inputAspirasi->kamera)
                                        <a href="{{ asset('storage/aspirasi/' . $aspirasi->inputAspirasi->kamera) }}" target="_blank">
                                            <img src="{{ asset('storage/aspirasi/' . $aspirasi->inputAspirasi->kamera) }}"
                                                 alt="Foto"
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; cursor: pointer;"
                                                 class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span data-toggle="tooltip" title="{{ $aspirasi->inputAspirasi->keterangan ?? '-' }}">
                                        {{ Str::limit($aspirasi->inputAspirasi->keterangan ?? '-', 80) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="badge {{ $aspirasi->status_badge }}">
                                        <i class="{{ $aspirasi->status_icon }}"></i> {{ $aspirasi->status }}
                                    </div>
                                </td>
                                <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('siswa.aspirasi.show', $aspirasi->id) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada aspirasi</p>
                                        <a href="{{ route('siswa.input-aspirasi.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Buat Aspirasi Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($aspirasis->hasPages())
                    <div class="mt-3">
                        {{ $aspirasis->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
