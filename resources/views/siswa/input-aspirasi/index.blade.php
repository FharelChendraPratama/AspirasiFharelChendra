@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4>Input Aspirasi - Pengaduan Sarana & Prasarana</h4>
        <div class="card-header-action">
          <a href="{{ route('siswa.input-aspirasi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Aspirasi
          </a>
        </div>
      </div>
      <div class="card-body p-0">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped" id="sortable-table">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Foto Bukti</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($inputAspirasis as $index => $aspirasi)
              <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><div class="badge badge-primary">{{ $aspirasi->kategori->keterangan ?? '-' }}</div></td>
                <td>{{ $aspirasi->lokasi }}</td>
                <td>
                  @if($aspirasi->kamera)
                    <a href="{{ asset('storage/aspirasi/' . $aspirasi->kamera) }}" target="_blank">
                      <img src="{{ asset('storage/aspirasi/' . $aspirasi->kamera) }}"
                           alt="Foto Bukti"
                           style="max-width: 80px; max-height: 80px; object-fit: cover; border-radius: 5px; cursor: pointer;"
                           class="img-thumbnail">
                    </a>
                  @else
                    <span class="text-muted">Tidak ada foto</span>
                  @endif
                </td>
                <td>
                  <span data-toggle="tooltip" title="{{ $aspirasi->keterangan }}">
                    {{ Str::limit($aspirasi->keterangan, 50) }}
                  </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($aspirasi->tanggal)->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('siswa.input-aspirasi.edit', $aspirasi->id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form action="{{ route('siswa.input-aspirasi.destroy', $aspirasi->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">Tidak ada data input aspirasi</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Initialize Bootstrap tooltips
  $(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
  });
</script>
@endsection
