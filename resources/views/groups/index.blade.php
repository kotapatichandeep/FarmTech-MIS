@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">SHG / FPG Management</h2>
            <p class="text-muted small mb-0">Manage Self Help Groups and Farmer Producer Groups</p>
        </div>
        <a href="{{ route(Auth::user()->role . '.groups.create') }}" class="btn btn-primary d-flex align-items-center">
            <i class="fas fa-plus-circle me-2"></i> Register New Group
        </a>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Group Details</th>
                        <th>Type</th>
                        <th>District</th>
                        <th>Product Category</th>
                        <th>Members</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groups as $group)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="fw-bold text-dark">{{ $group->name }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $group->type == 'SHG' ? 'bg-info' : 'bg-success' }} px-3">
                                {{ $group->type }}
                            </span>
                        </td>
                        <td>{{ $group->district }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $group->product_category }}</span></td>
                        <td><div class="fw-bold text-primary">{{ $group->member_count }} Members</div></td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                <a href="{{ route(Auth::user()->role . '.groups.edit', $group) }}" class="btn btn-white btn-sm px-3 border-end" title="Edit"><i class="fas fa-edit text-warning"></i></a>
                                <form action="{{ route(Auth::user()->role . '.groups.destroy', $group) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-white btn-sm px-3" onclick="return confirm('Archive this group?')" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<style>
    .bg-primary-subtle { background: #e7f1ff; }
    .btn-white { background: white; color: #555; }
    .btn-white:hover { background: #f8f9fa; }
</style>
@endsection
