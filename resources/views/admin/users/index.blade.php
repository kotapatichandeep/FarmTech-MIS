@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-muted small mb-0">Manage system access and staff permissions</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-user-plus me-2"></i> Add New User
        </button>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">User Details</th>
                        <th>Email</th>
                        <th>System Role</th>
                        <th>Joined Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="rounded-circle me-3" width="40" height="40">
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'admin' ? 'bg-primary' : 'bg-secondary' }} px-3">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td><div class="small text-muted">{{ $user->created_at->format('M d, Y') }}</div></td>
                        <td class="text-end pe-4">
                            @if($user->id !== Auth::id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Revoke system access for this user?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                            @else
                                <span class="badge bg-light text-dark border">Active Account</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold px-3 pt-3">Create System User</h5>
                    <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="form-label small fw-bold text-muted">Full Name</label><input type="text" name="name" class="form-control" placeholder="Enter name" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold text-muted">Email Address</label><input type="email" name="email" class="form-control" placeholder="email@farmtech.com" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold text-muted">Password</label><input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold text-muted">Assign Role</label><select name="role" class="form-select"><option value="staff">Staff Member</option><option value="admin">System Administrator</option></select></div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
