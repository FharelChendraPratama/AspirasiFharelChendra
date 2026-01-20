@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Form Create Role</h4>
        </div>
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Role Selection Buttons -->
            <div class="mb-4">
                <button type="button" class="btn btn-lg btn-outline-success role-btn active" data-role="siswa">
                    Siswa
                </button>
                <button type="button" class="btn btn-lg btn-outline-primary role-btn" data-role="admin">
                    Admin
                </button>
            </div>

            <!-- Form Container -->
            <div class="p-4">
                <h5 class="mb-4">Silahkan Diisi</h5>

                <form action="{{ route('admin.users.store') }}" method="POST" id="userForm">
                    @csrf
                    <input type="hidden" name="role" id="roleInput" value="siswa">

                    <!-- Common Fields -->
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Name</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="Full Name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Siswa-specific Fields -->
                    <div id="siswaFields">
                        <div class="form-group row">
                            <label for="nis" class="col-sm-3 col-form-label">NIS</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis"
                                    name="nis" placeholder="Nomor Induk Siswa" value="{{ old('nis') }}">
                                @error('nis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="kelas" class="col-sm-3 col-form-label">Kelas</label>
                            <div class="col-sm-9">
                                <select name="kelas" id="kelas"
                                    class="form-control @error('kelas') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>

                                @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Jurusan</label>
                            <div class="col-sm-9">
                                <input type="text" name="jurusan"
                                    class="form-control @error('jurusan') is-invalid @enderror"
                                    placeholder="Example : XII RPL 1" value="{{ old('jurusan') }}" required>
                                @error('jurusan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="username" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                id="username" name="username" placeholder="Username for login"
                                value="{{ old('username') }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="password" class="col-sm-3 col-form-label">Password</label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Minimum 8 characters" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create User
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const roleBtns = document.querySelectorAll('.role-btn');
                const siswaFields = document.getElementById('siswaFields');
                const roleInput = document.getElementById('roleInput');
                const nisInput = document.getElementById('nis');
                const kelasInput = document.getElementById('kelas');

                roleBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        // Remove active class from all buttons
                        roleBtns.forEach(b => {
                            b.classList.remove('active');
                            if (b.dataset.role === 'siswa') {
                                b.classList.remove('btn-success');
                                b.classList.add('btn-outline-success');
                            } else {
                                b.classList.remove('btn-primary');
                                b.classList.add('btn-outline-primary');
                            }
                        });

                        // Add active class to clicked button
                        this.classList.add('active');
                        const role = this.dataset.role;

                        if (role === 'siswa') {
                            this.classList.remove('btn-outline-success');
                            this.classList.add('btn-success');
                            siswaFields.style.display = 'block';
                            nisInput.required = true;
                            kelasInput.required = true;
                        } else {
                            this.classList.remove('btn-outline-primary');
                            this.classList.add('btn-primary');
                            siswaFields.style.display = 'none';
                            nisInput.required = false;
                            kelasInput.required = false;
                            nisInput.value = '';
                            kelasInput.value = '';
                        }

                        roleInput.value = role;
                    });
                });

                // Set initial state
                @if (old('role') === 'admin')
                    document.querySelector('[data-role="admin"]').click();
                @endif
            });
        </script>
    @endpush
@endsection
