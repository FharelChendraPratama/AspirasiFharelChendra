@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4>Users Table</h4>
        <div class="card-header-action">
          <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New User
          </a>
        </div>
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        <!-- Filter Buttons -->
        <div class="mb-3">
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-info filter-btn active" data-filter="all">
              <i class="fas fa-users"></i> All Users ({{ $users->count() }})
            </button>
            <button type="button" class="btn btn-outline-success filter-btn" data-filter="siswa">
              <i class="fas fa-user-graduate"></i> Siswa Only ({{ $users->where('role', 'siswa')->count() }})
            </button>
            <button type="button" class="btn btn-outline-primary filter-btn" data-filter="admin">
              <i class="fas fa-user-shield"></i> Admin Only ({{ $users->where('role', 'admin')->count() }})
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-striped table-hover" id="usersTable">
            <thead>
              <tr>
                <th class="text-center" style="width: 50px;">
                  <i class="fas fa-th"></i>
                </th>
                <th>Name</th>
                <th>Username</th>
                <th>Role</th>
                <th>Created At</th>
                <th style="width: 200px;">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
              <tr class="user-row" data-role="{{ $user->role }}">
                <td class="text-center">
                  <div class="sort-handler">
                    <i class="fas fa-th"></i>
                  </div>
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>
                  @if($user->role == 'admin')
                    <span class="badge badge-primary">
                      <i class="fas fa-user-shield"></i> Admin
                    </span>
                  @else
                    <span class="badge badge-success">
                      <i class="fas fa-user-graduate"></i> Siswa
                    </span>
                  @endif
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted">No users found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const userRows = document.querySelectorAll('.user-row');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update button states
            filterBtns.forEach(b => {
                b.classList.remove('active');
                if (b.dataset.filter === 'all') {
                    b.classList.remove('btn-info');
                    b.classList.add('btn-outline-info');
                } else if (b.dataset.filter === 'siswa') {
                    b.classList.remove('btn-success');
                    b.classList.add('btn-outline-success');
                } else {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-outline-primary');
                }
            });

            this.classList.add('active');
            const filter = this.dataset.filter;

            if (filter === 'all') {
                this.classList.remove('btn-outline-info');
                this.classList.add('btn-info');
            } else if (filter === 'siswa') {
                this.classList.remove('btn-outline-success');
                this.classList.add('btn-success');
            } else {
                this.classList.remove('btn-outline-primary');
                this.classList.add('btn-primary');
            }

            // Filter rows
            userRows.forEach(row => {
                if (filter === 'all' || row.dataset.role === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
@endsection
