@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h4>Edit Kategori</h4>
  </div>

  <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card-body">

      <div class="form-group row">
        <label for="name_kategori" class="col-sm-3 col-form-label">
          Nama Kategori
        </label>
        <div class="col-sm-9">
          <input type="text"
                 class="form-control @error('name_kategori') is-invalid @enderror"
                 id="name_kategori"
                 name="name_kategori"
                 value="{{ old('name_kategori', $kategori->name_kategori) }}"
                 required>
          @error('name_kategori')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="form-group row">
        <label for="keterangan" class="col-sm-3 col-form-label">
          Keterangan
        </label>
        <div class="col-sm-9">
          <input type="text"
                 class="form-control @error('keterangan') is-invalid @enderror"
                 id="keterangan"
                 name="keterangan"
                 value="{{ old('keterangan', $kategori->keterangan) }}">
          @error('keterangan')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

    </div>

    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Kategori</button>
      <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
