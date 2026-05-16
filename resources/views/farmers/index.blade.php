@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Farmer Records</h2>
            <p class="text-muted small mb-0">Manage and track digital farmer profiles</p>
        </div>
        <a href="{{ route(Auth::user()->role . '.farmers.create') }}" class="btn btn-primary d-flex align-items-center">
            <i class="fas fa-plus-circle me-2"></i> Add New Farmer
        </a>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route(Auth::user()->role . '.farmers.index') }}" method="GET" class="row g-2">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, ID or mobile..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-light border w-100 fw-bold" type="submit">Search</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route(Auth::user()->role . '.farmers.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Farmer Details</th>
                        <th>Mobile</th>
                        <th>Village / District</th>
                        <th>Crop Type</th>
                        <th>Land (Ac)</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($farmers as $farmer)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success-subtle text-success rounded-3 p-2 me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $farmer->name }}</div>
                                    <div class="text-muted small">ID: {{ $farmer->farmer_id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-500"><i class="fas fa-phone-alt me-1 text-muted"></i> {{ $farmer->mobile }}</div>
                        </td>
                        <td>
                            <div class="fw-500">{{ $farmer->village }}</div>
                            <div class="text-muted small">{{ $farmer->district }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $farmer->crop_type }}</span>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $farmer->land_area }}</div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                <a href="{{ route(Auth::user()->role . '.farmers.show', $farmer) }}" class="btn btn-white btn-sm px-3 border-end" title="View"><i class="fas fa-eye text-primary"></i></a>
                                <a href="{{ route(Auth::user()->role . '.farmers.edit', $farmer) }}" class="btn btn-white btn-sm px-3 border-end" title="Edit"><i class="fas fa-edit text-warning"></i></a>
                                @if(Auth::user()->role === 'admin')
                                <form action="{{ route('admin.farmers.destroy', $farmer) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-white btn-sm px-3" onclick="return confirm('Archive this record?')" title="Delete"><i class="fas fa-trash text-danger"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-folder-open fs-1 text-muted mb-3"></i>
                                <h5 class="text-muted">No records found</h5>
                                <p class="small text-muted">Try adjusting your search criteria</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 border-0">
            {{ $farmers->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<style>
    .bg-success-subtle { background: #e1f5ea; }
    .fw-500 { font-weight: 500; }
    .btn-white { background: white; color: #555; }
    .btn-white:hover { background: #f8f9fa; }
</style>
@endsection
