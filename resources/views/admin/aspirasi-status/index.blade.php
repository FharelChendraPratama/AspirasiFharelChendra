@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
      <div class="alert-body">
        <button class="close" data-dismiss="alert">
          <span>&times;</span>
        </button>
        {{ session('success') }}
      </div>
    </div>
    @endif

    <div class="card">
      <div class="card-header">
        <h4>Kelola Status Aspirasi</h4>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped" id="aspirasi-table">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Kategori</th>
                <th>Aspirasi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($aspirasis as $index => $aspirasi)
              <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $aspirasi->siswa->name ?? '-' }}</td>
                <td>{{ $aspirasi->siswa->nisn ?? '-' }}</td>
                <td>
                  <div class="badge badge-primary">{{ $aspirasi->kategori->keterangan ?? '-' }}</div>
                </td>
                <td>
                  <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $aspirasi->inputAspirasi->keterangan ?? '-' }}
                  </div>
                </td>
                <td>
                  @if($aspirasi->status == 'Menunggu')
                    <div class="badge badge-warning">{{ $aspirasi->status }}</div>
                  @elseif($aspirasi->status == 'Proses')
                    <div class="badge badge-info">{{ $aspirasi->status }}</div>
                  @else
                    <div class="badge badge-success">{{ $aspirasi->status }}</div>
                  @endif
                </td>
                <td>{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                <td>
                  @if($aspirasi->status != 'Selesai')
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModal{{ $aspirasi->id }}">
                      <i class="fas fa-edit"></i> Update Status
                    </button>
                  @else
                    <span class="badge badge-success">
                      <i class="fas fa-check"></i> Selesai
                    </span>
                  @endif
                </td>
              </tr>

              <!-- Modal Edit Status -->
              <div class="modal fade" id="editModal{{ $aspirasi->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $aspirasi->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="editModalLabel{{ $aspirasi->id }}">Update Status Aspirasi</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.aspirasi-status.update', $aspirasi->id) }}" method="POST">
                      @csrf
                      @method('PUT')
                      <div class="modal-body">
                        <div class="form-group">
                          <label><strong>Nama Siswa:</strong></label>
                          <p>{{ $aspirasi->siswa->name ?? '-' }} ({{ $aspirasi->siswa->nisn ?? '-' }})</p>
                        </div>
                        <div class="form-group">
                          <label><strong>Kategori:</strong></label>
                          <p>{{ $aspirasi->kategori->keterangan ?? '-' }}</p>
                        </div>
                        <div class="form-group">
                          <label><strong>Isi Aspirasi:</strong></label>
                          <p class="text-justify">{{ $aspirasi->inputAspirasi->keterangan ?? '-' }}</p>
                        </div>
                        <hr>

                        <!-- Status Progress Info -->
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
                          <select name="status" id="status{{ $aspirasi->id }}" class="form-control" required>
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
                          <textarea name="feedback" id="feedback{{ $aspirasi->id }}" class="form-control" rows="4" placeholder="Berikan keterangan atau feedback untuk siswa...">{{ $aspirasi->feedback }}</textarea>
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
              @empty
              <tr>
                <td colspan="8" class="text-center">Tidak ada data aspirasi</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Auto hide alert after 3 seconds
  setTimeout(function() {
    $('.alert').fadeOut('slow');
  }, 3000);
</script>
@endpush
