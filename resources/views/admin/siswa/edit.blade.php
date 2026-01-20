@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h4>Edit Siswa</h4>
  </div>
  <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card-body">
      <div class="form-group row">
        <label for="name" class="col-sm-3 col-form-label">Name</label>
        <div class="col-sm-9">
          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ old('name', $siswa->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="form-group row">
        <label for="nis" class="col-sm-3 col-form-label">NIS</label>
        <div class="col-sm-9">
          <input type="number" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" placeholder="NIS" value="{{ old('nis', $siswa->nis) }}" required>
          @error('nis')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="form-group row">
        <label for="kelas" class="col-sm-3 col-form-label">Kelas</label>
        <div class="col-sm-9">
          <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas" placeholder="Kelas" value="{{ old('kelas', $siswa->kelas) }}" required>
          @error('kelas')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Siswa</button>
      <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
