@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Kategori Table</h4>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
          + Add Kategori
        </a>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped" id="sortable-table">
            <thead>
              <tr>
                <th class="text-center">
                  <i class="fas fa-th"></i>
                </th>
                <th>Keterangan Kategori</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kategoris as $kategori)
              <tr>
                <td>
                  <div class="sort-handler">
                    <i class="fas fa-th"></i>
                  </div>
                </td>
                <td>{{ $kategori->keterangan ?? '-' }}</td>
                <td>{{ $kategori->created_at->format('Y-m-d') }}</td>
                <td>
                  <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-sm btn-primary">
                    Edit
                  </a>

                  <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                      onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach

              @if($kategoris->isEmpty())
              <tr>
                <td colspan="5" class="text-center text-muted">
                  Data kategori belum tersedia
                </td>
              </tr>
              @endif
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
