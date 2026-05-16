@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-success text-white p-4 border-0 shadow-lg" style="background: linear-gradient(135deg, #198754 0%, #0a3d25 100%) !important;">
                <h2 class="fw-bold mb-1">Hello, {{ Auth::user()->name }}!</h2>
                <p class="opacity-75 mb-0">Operational dashboard for FarmTech MIS Staff.</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-4" data-aos="zoom-in">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="bg-primary-subtle text-primary p-3 rounded-circle me-4">
                        <i class="fas fa-users fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Assigned Farmers</h6>
                        <h2 class="fw-bold mb-0">{{ $totalFarmers }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="bg-warning-subtle text-warning p-3 rounded-circle me-4">
                        <i class="fas fa-clock fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Pending Approvals</h6>
                        <h2 class="fw-bold mb-0">{{ $pendingSchemes }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="bg-info-subtle text-info p-3 rounded-circle me-4">
                        <i class="fas fa-check-double fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-1">Active Schemes</h6>
                        <h2 class="fw-bold mb-0">{{ $activeSchemes }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-right">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="fw-bold mb-0">Recently Onboarded Farmers</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($recentFarmers as $farmer)
                        <li class="list-group-item px-4 py-3 border-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-3"><i class="fas fa-user text-muted"></i></div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $farmer->name }}</div>
                                        <div class="text-muted small">{{ $farmer->village }}</div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark border">{{ $farmer->created_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between">
                    <h5 class="fw-bold mb-0">Recent Scheme Status</h5>
                    <a href="{{ route('staff.beneficiaries.index') }}" class="small text-success fw-bold text-decoration-none">Update Status</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr><th>Farmer</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach($recentAssignments as $assignment)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $assignment->farmer->name }}</div>
                                        <div class="small text-muted">{{ $assignment->scheme->name }}</div>
                                    </td>
                                    <td class="pe-4">
                                        <span class="badge {{ $assignment->status == 'Approved' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $assignment->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-subtle { background: rgba(13, 110, 253, 0.1); }
    .bg-warning-subtle { background: rgba(255, 152, 0, 0.1); }
    .bg-info-subtle { background: rgba(13, 202, 240, 0.1); }
</style>
@endsection
