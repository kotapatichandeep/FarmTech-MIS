@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Government Schemes</h2>
            <p class="text-muted small mb-0">Explore available subsidies and agricultural support</p>
        </div>
        @if(Auth::user()->role === 'admin')
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSchemeModal">
            <i class="fas fa-plus-circle me-2"></i> Add New Scheme
        </button>
        @endif
    </div>

    <div class="row g-4">
        @foreach($schemes as $scheme)
        <div class="col-md-4" data-aos="fade-up">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="bg-success-subtle text-success p-3 rounded-4">
                            <i class="fas fa-landmark fs-4"></i>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted text-uppercase fw-bold">Subsidy Amount</div>
                            <div class="h4 fw-bold text-success mb-0">₹{{ number_format($scheme->subsidy_amount, 2) }}</div>
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">{{ $scheme->name }}</h5>
                    <p class="text-muted small mb-4">{{ Str::limit($scheme->description, 120) }}</p>
                    
                    <div class="d-flex align-items-center justify-content-between mt-auto">
                        <div class="d-flex -space-x-2">
                            <img src="https://ui-avatars.com/api/?name=Farmer&background=random" class="rounded-circle border border-2 border-white" width="30" alt="">
                            <img src="https://ui-avatars.com/api/?name=Agri&background=random" class="rounded-circle border border-2 border-white" width="30" alt="">
                        </div>
                        <span class="small text-muted fw-bold">150+ Applied</span>
                    </div>
                </div>
                @if(Auth::user()->role === 'admin')
                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <form action="{{ route('admin.schemes.destroy', $scheme) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm w-100 rounded-pill">Remove Scheme</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

@if(Auth::user()->role === 'admin')
<div class="modal fade" id="addSchemeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="{{ route('admin.schemes.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold px-3 pt-3">Register New Scheme</h5>
                    <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Scheme Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. PM-Kisan Samman Nidhi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Briefly describe the scheme and eligibility..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Subsidy Amount (₹)</label>
                        <input type="number" step="0.01" name="subsidy_amount" class="form-control" placeholder="6000.00" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Create Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
    .hover-lift:hover { transform: translateY(-10px); }
    .bg-success-subtle { background: #e1f5ea; }
    .-space-x-2 > img { margin-left: -10px; }
    .-space-x-2 > img:first-child { margin-left: 0; }
</style>
@endsection
