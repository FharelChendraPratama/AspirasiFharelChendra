@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Detail Aspirasi</h4>
                <div class="card-header-action">
                    <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Status Banner -->
                <div class="alert alert-{{ $aspirasi->status == 'Menunggu' ? 'warning' : ($aspirasi->status == 'Proses' ? 'info' : 'success') }} mb-4">
                    <div class="d-flex align-items-center">
                        <i class="{{ $aspirasi->status_icon }} fa-2x mr-3"></i>
                        <div>
                            <h5 class="mb-0">Status: {{ $aspirasi->status }}</h5>
                            <small>
                                @if($aspirasi->status == 'Menunggu')
                                    Aspirasi Anda sedang menunggu untuk ditinjau oleh admin
                                @elseif($aspirasi->status == 'Proses')
                                    Aspirasi Anda sedang dalam proses penanganan
                                @else
                                    Aspirasi Anda telah selesai ditangani
                                @endif
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Detail Information -->
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Aspirasi</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Kategori</td>
                                        <td>
                                            <span class="badge badge-primary">
                                                {{ $aspirasi->kategori->name_kategori ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi</td>
                                        <td>{{ $aspirasi->inputAspirasi->lokasi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Tanggal Dibuat</td>
                                        <td>{{ $aspirasi->created_at->format('d F Y, H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Terakhir Update</td>
                                        <td>{{ $aspirasi->updated_at->format('d F Y, H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Status</td>
                                        <td>
                                            <span class="badge {{ $aspirasi->status_badge }}">
                                                <i class="{{ $aspirasi->status_icon }}"></i> {{ $aspirasi->status }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="card border mt-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-comment-alt"></i> Keterangan</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $aspirasi->inputAspirasi->keterangan ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Foto Bukti -->
                        <div class="card border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-camera"></i> Foto Bukti</h6>
                            </div>
                            <div class="card-body text-center">
                                @if($aspirasi->inputAspirasi && $aspirasi->inputAspirasi->kamera)
                                    <a href="{{ asset('storage/aspirasi/' . $aspirasi->inputAspirasi->kamera) }}" target="_blank">
                                        <img src="{{ asset('storage/aspirasi/' . $aspirasi->inputAspirasi->kamera) }}"
                                             alt="Foto Bukti"
                                             class="img-fluid rounded shadow-sm"
                                             style="max-height: 400px; cursor: pointer;">
                                    </a>
                                    <p class="text-muted mt-2 mb-0"><small>Klik gambar untuk melihat ukuran penuh</small></p>
                                @else
                                    <div class="py-5">
                                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tidak ada foto bukti</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Section -->
                @if($aspirasi->feedback)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-reply"></i> Feedback dari Admin</h6>
                            </div>
                            <div class="card-body">
                                <div class="bg-light p-3 rounded">
                                    {{ $aspirasi->feedback }}
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-clock"></i> Dikirim pada: {{ $aspirasi->updated_at->format('d F Y, H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                    @if($aspirasi->status != 'Selesai')
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i>
                                Belum ada feedback dari admin. Anda akan menerima notifikasi ketika ada update.
                            </div>
                        </div>
                    </div>
                    @endif
                @endif

                <!-- Timeline -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-history"></i> Timeline</h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <!-- Created -->
                                    <div class="timeline-item {{ $aspirasi->status == 'Menunggu' ? 'active' : 'completed' }}">
                                        <div class="timeline-badge">
                                            <i class="fas fa-plus"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6>Aspirasi Dibuat</h6>
                                            <p class="text-muted mb-0">{{ $aspirasi->created_at->format('d F Y, H:i') }}</p>
                                        </div>
                                    </div>

                                    <!-- Proses -->
                                    <div class="timeline-item {{ $aspirasi->status == 'Proses' ? 'active' : ($aspirasi->status == 'Selesai' ? 'completed' : '') }}">
                                        <div class="timeline-badge">
                                            <i class="fas fa-spinner"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6>Dalam Proses</h6>
                                            @if($aspirasi->status != 'Menunggu')
                                                <p class="text-muted mb-0">Aspirasi sedang ditangani</p>
                                            @else
                                                <p class="text-muted mb-0">Menunggu...</p>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Selesai -->
                                    <div class="timeline-item {{ $aspirasi->status == 'Selesai' ? 'completed' : '' }}">
                                        <div class="timeline-badge">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6>Selesai</h6>
                                            @if($aspirasi->status == 'Selesai')
                                                <p class="text-muted mb-0">{{ $aspirasi->updated_at->format('d F Y, H:i') }}</p>
                                            @else
                                                <p class="text-muted mb-0">Menunggu...</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 60px;
    margin-bottom: 30px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 40px;
    height: calc(100% + 10px);
    width: 2px;
    background: #e0e0e0;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-badge {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    z-index: 1;
}

.timeline-item.active .timeline-badge {
    background: #ffc107;
    color: white;
    animation: pulse 2s infinite;
}

.timeline-item.completed .timeline-badge {
    background: #28a745;
    color: white;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 193, 7, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
    }
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}
</style>
@endsection
