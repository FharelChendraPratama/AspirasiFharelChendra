@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <!-- Breadcrumb -->
    <div class="mb-3">
      <a href="{{ route('admin.aspirasi-status.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>

    <!-- Header Card -->
    <div class="card card-primary">
      <div class="card-header">
        <h4><i class="fas fa-info-circle"></i> Detail Aspirasi</h4>
      </div>
    </div>

    <div class="row">
      <!-- Informasi Siswa -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="fas fa-user"></i> Informasi Siswa</h6>
          </div>
          <div class="card-body">
            <div class="text-center mb-3">
              <div class="avatar avatar-xl">
                @if(isset($aspirasi->siswa->photo))
                  <img src="{{ asset('storage/' . $aspirasi->siswa->photo) }}" alt="Photo" class="rounded-circle" width="100">
                @else
                  <div class="avatar-initials bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 36px;">
                    {{ strtoupper(substr($aspirasi->siswa->name ?? 'U', 0, 1)) }}
                  </div>
                @endif
              </div>
            </div>

            <table class="table table-borderless table-sm">
              <tr>
                <td width="40%"><strong>Nama</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->name ?? '-' }}</td>
              </tr>
              <tr>
                <td><strong>NIS</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->nis ?? '-' }}</td>
              </tr>
              @if(isset($aspirasi->siswa->kelas))
              <tr>
                <td><strong>Kelas</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->kelas }}</td>
              </tr>
              @endif
              @if(isset($aspirasi->siswa->jurusan))
              <tr>
                <td><strong>Jurusan</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->jurusan }}</td>
              </tr>
              @endif
              @if(isset($aspirasi->siswa->email))
              <tr>
                <td><strong>Email</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->email }}</td>
              </tr>
              @endif
              @if(isset($aspirasi->siswa->no_hp))
              <tr>
                <td><strong>No. HP</strong></td>
                <td>:</td>
                <td>{{ $aspirasi->siswa->no_hp }}</td>
              </tr>
              @endif
            </table>
          </div>
        </div>

        <!-- Status Card -->
        <div class="card">
          <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-flag"></i> Status Aspirasi</h6>
          </div>
          <div class="card-body text-center">
            @if($aspirasi->status == 'Menunggu')
              <div class="mb-3">
                <i class="fas fa-clock fa-3x text-warning"></i>
              </div>
              <h5 class="badge badge-warning badge-lg mb-2">Menunggu</h5>
              <p class="text-muted mb-0">Aspirasi sedang menunggu untuk diproses</p>
            @elseif($aspirasi->status == 'Proses')
              <div class="mb-3">
                <i class="fas fa-spinner fa-spin fa-3x text-info"></i>
              </div>
              <h5 class="badge badge-info badge-lg mb-2">Dalam Proses</h5>
              <p class="text-muted mb-0">Aspirasi sedang dalam penanganan</p>
            @else
              <div class="mb-3">
                <i class="fas fa-check-circle fa-3x text-success"></i>
              </div>
              <h5 class="badge badge-success badge-lg mb-2">Selesai</h5>
              <p class="text-muted mb-0">Aspirasi telah selesai ditangani</p>
            @endif

            <hr>

            @if($aspirasi->status != 'Selesai')
              <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#editModal">
                <i class="fas fa-edit"></i> Update Status
              </button>
            @endif
          </div>
        </div>
      </div>

      <!-- Detail Aspirasi -->
      <div class="col-md-8">
        <!-- Informasi Aspirasi -->
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="fas fa-file-alt"></i> Detail Aspirasi</h6>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="text-muted mb-1"><strong>Kategori</strong></label>
                <div>
                  <span class="badge badge-primary badge-lg">
                    {{ $aspirasi->kategori->name_kategori ?? '-' }}
                  </span>
                </div>
              </div>
              <div class="col-md-6">
                <label class="text-muted mb-1"><strong>Tanggal Pengajuan</strong></label>
                <div>
                  <i class="fas fa-calendar-alt text-primary"></i>
                  {{ $aspirasi->created_at->format('d F Y') }}
                  <br>
                  <i class="fas fa-clock text-primary"></i>
                  {{ $aspirasi->created_at->format('H:i') }} WIB
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="text-muted mb-2"><strong>Isi Aspirasi</strong></label>
              <div class="alert alert-light border">
                <p class="text-justify mb-0" style="line-height: 1.8;">
                  {{ $aspirasi->inputAspirasi->keterangan ?? '-' }}
                </p>
              </div>
            </div>

            @if($aspirasi->inputAspirasi->lampiran ?? false)
            <div class="mb-3">
              <label class="text-muted mb-2"><strong>Lampiran</strong></label>
              <div>
                <a href="{{ asset('storage/' . $aspirasi->inputAspirasi->lampiran) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                  <i class="fas fa-paperclip"></i> Lihat Lampiran
                </a>
              </div>
            </div>
            @endif
          </div>
        </div>

        <!-- Feedback/Tanggapan -->
        <div class="card">
          <div class="card-header bg-success text-white">
            <h6 class="mb-0"><i class="fas fa-comment-dots"></i> Feedback/Tanggapan</h6>
          </div>
          <div class="card-body">
            @if($aspirasi->feedback)
              <div class="alert alert-success">
                <div class="d-flex">
                  <div class="mr-3">
                    <i class="fas fa-user-tie fa-2x"></i>
                  </div>
                  <div class="flex-grow-1">
                    <strong>Admin/Pengelola:</strong>
                    <p class="mb-0 mt-2 text-justify" style="line-height: 1.8;">
                      {{ $aspirasi->feedback }}
                    </p>
                    <small class="text-muted">
                      <i class="fas fa-clock"></i> {{ $aspirasi->updated_at->format('d F Y, H:i') }} WIB
                    </small>
                  </div>
                </div>
              </div>
            @else
              <div class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>Belum ada feedback untuk aspirasi ini</p>
              </div>
            @endif
          </div>
        </div>

        <!-- Timeline/Riwayat Status -->
        <div class="card">
          <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-history"></i> Riwayat Status</h6>
          </div>
          <div class="card-body">
            <div class="timeline">
              <!-- Aspirasi Diajukan -->
              <div class="timeline-item">
                <div class="timeline-marker bg-primary">
                  <i class="fas fa-paper-plane"></i>
                </div>
                <div class="timeline-content">
                  <div class="timeline-header">
                    <strong>Aspirasi Diajukan</strong>
                    <span class="badge badge-primary">Baru</span>
                  </div>
                  <p class="mb-1">Aspirasi telah diajukan oleh {{ $aspirasi->siswa->name ?? '-' }}</p>
                  <small class="text-muted">
                    <i class="fas fa-calendar"></i> {{ $aspirasi->created_at->format('d F Y, H:i') }} WIB
                  </small>
                </div>
              </div>

              <!-- Dalam Proses -->
              @if($aspirasi->status == 'Proses' || $aspirasi->status == 'Selesai')
              <div class="timeline-item">
                <div class="timeline-marker bg-info">
                  <i class="fas fa-spinner"></i>
                </div>
                <div class="timeline-content">
                  <div class="timeline-header">
                    <strong>Dalam Proses</strong>
                    <span class="badge badge-info">Proses</span>
                  </div>
                  <p class="mb-1">Aspirasi sedang dalam proses penanganan</p>
                  <small class="text-muted">
                    <i class="fas fa-calendar"></i> {{ $aspirasi->updated_at->format('d F Y, H:i') }} WIB
                  </small>
                </div>
              </div>
              @endif

              <!-- Selesai -->
              @if($aspirasi->status == 'Selesai')
              <div class="timeline-item">
                <div class="timeline-marker bg-success">
                  <i class="fas fa-check-circle"></i>
                </div>
                <div class="timeline-content">
                  <div class="timeline-header">
                    <strong>Selesai Ditangani</strong>
                    <span class="badge badge-success">Selesai</span>
                  </div>
                  <p class="mb-1">Aspirasi telah selesai ditangani oleh admin</p>
                  <small class="text-muted">
                    <i class="fas fa-calendar"></i> {{ $aspirasi->updated_at->format('d F Y, H:i') }} WIB
                  </small>
                </div>
              </div>
              @endif

              <!-- Status Menunggu (jika masih menunggu) -->
              @if($aspirasi->status == 'Menunggu')
              <div class="timeline-item timeline-pending">
                <div class="timeline-marker bg-secondary">
                  <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="timeline-content">
                  <div class="timeline-header">
                    <strong>Menunggu Proses</strong>
                    <span class="badge badge-secondary">Pending</span>
                  </div>
                  <p class="mb-1 text-muted">Menunggu untuk diproses oleh admin</p>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Status -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Update Status Aspirasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('admin.aspirasi-status.update', $aspirasi->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="alert alert-info">
            <strong>Status saat ini:</strong>
            @if($aspirasi->status == 'Menunggu')
              <span class="badge badge-warning">Menunggu</span>
              <p class="mb-0 mt-2"><small>Klik "Proses" untuk memulai penanganan aspirasi ini.</small></p>
            @elseif($aspirasi->status == 'Proses')
              <span class="badge badge-info">Proses</span>
              <p class="mb-0 mt-2"><small>Aspirasi sedang diproses. Klik "Selesai" jika sudah selesai ditangani.</small></p>
            @endif
          </div>

          <div class="form-group">
            <label for="status">Update Status <span class="text-danger">*</span></label>
            <select name="status" id="status" class="form-control" required>
              @if($aspirasi->status == 'Menunggu')
                <option value="Menunggu" selected>Menunggu</option>
                <option value="Proses">Proses</option>
              @elseif($aspirasi->status == 'Proses')
                <option value="Proses" selected>Proses</option>
                <option value="Selesai">Selesai</option>
              @endif
            </select>
            <small class="form-text text-muted">
              @if($aspirasi->status == 'Menunggu')
                Status hanya bisa diubah ke "Proses"
              @elseif($aspirasi->status == 'Proses')
                Status hanya bisa diubah ke "Selesai"
              @endif
            </small>
          </div>

          <div class="form-group">
            <label for="feedback">Feedback/Keterangan</label>
            <textarea name="feedback" id="feedback" class="form-control" rows="5" placeholder="Berikan keterangan atau feedback untuk siswa...">{{ $aspirasi->feedback }}</textarea>
            <small class="form-text text-muted">Feedback ini akan dilihat oleh siswa</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            @if($aspirasi->status == 'Menunggu')
              <i class="fas fa-play"></i> Mulai Proses
            @elseif($aspirasi->status == 'Proses')
              <i class="fas fa-check"></i> Tandai Selesai
            @endif
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  /* Avatar Styles */
  .avatar-xl {
    width: 100px;
    height: 100px;
  }

  .avatar-initials {
    font-weight: 600;
  }

  /* Badge Large */
  .badge-lg {
    padding: 10px 16px;
    font-size: 16px;
    font-weight: 600;
  }

  /* Timeline Styles */
  .timeline {
    position: relative;
    padding: 0;
  }

  .timeline-item {
    position: relative;
    padding-left: 60px;
    padding-bottom: 30px;
  }

  .timeline-item:last-child {
    padding-bottom: 0;
  }

  .timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: 22px;
    top: 45px;
    height: calc(100% - 30px);
    width: 3px;
    background: linear-gradient(to bottom, #6777ef 0%, #ddd 100%);
  }

  .timeline-item.timeline-pending:before {
    background: #ddd !important;
  }

  .timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  }

  .timeline-content {
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 8px;
    border-left: 4px solid #6777ef;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  .timeline-pending .timeline-content {
    border-left-color: #95a5a6;
    opacity: 0.7;
  }

  .timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }

  .timeline-header strong {
    font-size: 16px;
    color: #34395e;
  }

  /* Card Header Colors */
  .card-header.bg-primary {
    background-color: #6777ef !important;
  }

  .card-header.bg-info {
    background-color: #3abaf4 !important;
  }

  .card-header.bg-success {
    background-color: #47c363 !important;
  }

  /* Table Borderless Custom */
  .table-borderless td {
    padding: 8px 5px;
    vertical-align: top;
  }

  /* Alert Custom */
  .alert-light {
    background-color: #f8f9fa;
    border: 1px solid #e3e6f0;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .timeline-marker {
      width: 35px;
      height: 35px;
      font-size: 14px;
    }

    .timeline-item {
      padding-left: 50px;
    }

    .timeline-item:not(:last-child):before {
      left: 17px;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  $(document).ready(function() {
    // Animation on load
    $('.card').each(function(index) {
      $(this).css('opacity', '0').delay(index * 100).animate({
        opacity: 1
      }, 500);
    });

    // Timeline animation
    $('.timeline-item').each(function(index) {
      $(this).css({
        'opacity': '0',
        'transform': 'translateX(-20px)'
      }).delay(index * 200).animate({
        opacity: 1
      }, 500);
    });
  });
</script>
@endpush
