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
                    @if (session('success'))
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
                                        <td>
                                            <div class="badge badge-primary">{{ $aspirasi->kategori->keterangan ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $aspirasi->lokasi }}</td>
                                        <td>
                                            @if ($aspirasi->kamera)
                                                <a href="{{ asset('storage/aspirasi/' . $aspirasi->kamera) }}"
                                                    target="_blank">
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
                                            @php
                                                $status = $aspirasi->aspirasi->status ?? 'Menunggu';
                                            @endphp

                                            @if (in_array($status, ['Proses', 'Selesai']))
                                                <button type="button" class="btn btn-primary btn-sm"
                                                    onclick="tidakBisaEdit('{{ $status }}')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @else
                                                <a href="{{ route('siswa.input-aspirasi.edit', $aspirasi->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif

                                            <form action="{{ route('siswa.input-aspirasi.destroy', $aspirasi->id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   <script>
function tidakBisaEdit(status) {
    Swal.fire({
        icon: 'warning',
        title: 'Aksi Tidak Diizinkan',
        html: `
            <div style="
                font-family: 'Poppins', sans-serif;
                text-align: left;
                line-height: 1.7;
                margin-top: 10px;
            ">
                <p style="
                    font-size: 14px;
                    color: #444;
                    margin-bottom: 14px;
                ">
                    Data aspirasi ini <b>tidak dapat diedit</b> karena saat ini sedang
                    berada dalam tahap penyelesaian oleh pihak terkait.
                </p>

                <div style="
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    margin-top: 10px;
                ">
                    <span style="
                        font-size: 13px;
                        color: #6c757d;
                    ">
                        Status saat ini:
                    </span>

                    <span style="
                        background-color: #e3f2fd;
                        color: #0d6efd;
                        padding: 4px 12px;
                        border-radius: 20px;
                        font-size: 12px;
                        font-weight: 500;
                    ">
                        ${status}
                    </span>
                </div>
            </div>
        `,
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#0d6efd',
        customClass: {
            popup: 'swal-poppins',
            title: 'swal-title'
        },
        backdrop: 'rgba(0,0,0,0.45)',
        allowOutsideClick: false
    });
}
</script>
<style>
    .swal-poppins {
    border-radius: 14px !important;
    padding: 24px !important;
}

.swal-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 600 !important;
    font-size: 18px !important;
    color: #212529 !important;
}

</style>
@endsection
