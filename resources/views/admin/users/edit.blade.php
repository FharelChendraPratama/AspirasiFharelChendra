@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h4>Edit User</h4>
  </div>
  <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card-body">
      <div class="form-group row">
        <label for="name" class="col-sm-3 col-form-label">Name</label>
        <div class="col-sm-9">
          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ old('name', $user->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="form-group row">
        <label for="username" class="col-sm-3 col-form-label">Username</label>
        <div class="col-sm-9">
          <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Username" value="{{ old('username', $user->username) }}" required>
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="form-group row">
        <label for="password" class="col-sm-3 col-form-label">Password</label>
        <div class="col-sm-9">
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave blank to keep current password">
          <small class="form-text text-muted">Leave blank if you don't want to change password</small>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <fieldset class="form-group">
        <div class="row">
          <div class="col-form-label col-sm-3 pt-0">Role</div>
          <div class="col-sm-9">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin" {{ old('role', $user->role) == 'admin' ? 'checked' : '' }} required>
              <label class="form-check-label" for="roleAdmin">
                Admin
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="role" id="roleSiswa" value="siswa" {{ old('role', $user->role) == 'siswa' ? 'checked' : '' }}>
              <label class="form-check-label" for="roleSiswa">
                Siswa
              </label>
            </div>
            @error('role')
              <small class="text-danger">{{ $message }}</small>
            @enderror
          </div>
        </div>
      </fieldset>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update User</button>
      <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
