@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-success text-white p-4 border-0 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #198754 0%, #0a3d25 100%) !important;">
                <div class="position-relative z-index-1">
                    <h2 class="fw-bold mb-1">Welcome back, {{ Auth::user()->name }}!</h2>
                    <p class="opacity-75 mb-0">Here is what's happening with FarmTech MIS today.</p>
                </div>
                <!-- Decorative Circle -->
                <div class="position-absolute" style="width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -100px; right: -50px;"></div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-light-primary rounded-circle p-3">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                        <span class="badge bg-soft-success text-success">+12% <i class="fas fa-arrow-up small"></i></span>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Farmers</h6>
                    <h2 class="fw-bold mb-0">{{ $totalFarmers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-light-success rounded-circle p-3">
                            <i class="fas fa-user-friends text-success fs-4"></i>
                        </div>
                        <span class="badge bg-soft-info text-info">Active</span>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">SHGs / FPGs</h6>
                    <h2 class="fw-bold mb-0">{{ $totalGroups }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-light-warning rounded-circle p-3">
                            <i class="fas fa-hand-holding-heart text-warning fs-4"></i>
                        </div>
                        <span class="badge bg-soft-warning text-warning">8 Pending</span>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">Approved Schemes</h6>
                    <h2 class="fw-bold mb-0">{{ $approvedBeneficiaries }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-light-info rounded-circle p-3">
                            <i class="fas fa-box-open text-info fs-4"></i>
                        </div>
                        <span class="badge bg-soft-primary text-primary">New Items</span>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Products</h6>
                    <h2 class="fw-bold mb-0">14</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Activity -->
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-up" data-aos-delay="500">
            <div class="card h-100">
                <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Farmer Registration Trends</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border" type="button">Monthly <i class="fas fa-chevron-down small ms-1"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="registrationChart" height="280"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="600">
            <div class="card h-100">
                <div class="card-header bg-transparent border-0 py-3"><h5 class="fw-bold mb-0">Quick Actions</h5></div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.farmers.create') }}" class="btn btn-light text-start border p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle text-primary p-2 rounded-3 me-3"><i class="fas fa-user-plus"></i></div>
                                <div>
                                    <div class="fw-bold">Register Farmer</div>
                                    <div class="small text-muted">Add a new farmer to the MIS</div>
                                </div>
                            </div>
                        </a>
                        <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-light text-start border p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success-subtle text-success p-2 rounded-3 me-3"><i class="fas fa-file-invoice"></i></div>
                                <div>
                                    <div class="fw-bold">Track Schemes</div>
                                    <div class="small text-muted">View beneficiary status</div>
                                </div>
                            </div>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-light text-start border p-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning-subtle text-warning p-2 rounded-3 me-3"><i class="fas fa-chart-pie"></i></div>
                                <div>
                                    <div class="fw-bold">System Reports</div>
                                    <div class="small text-muted">Download analytics data</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" data-aos="fade-up" data-aos-delay="700">
            <div class="card mb-4">
                <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Activity Log</h5>
                    <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-sm btn-link text-success text-decoration-none fw-bold">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Farmer Name</th>
                                    <th>Scheme</th>
                                    <th>Status</th>
                                    <th>Registration Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities as $activity)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-3"><i class="fas fa-user text-muted"></i></div>
                                            <div class="fw-bold">{{ $activity->farmer->name }}</div>
                                        </div>
                                    </td>
                                    <td>{{ $activity->scheme->name }}</td>
                                    <td>
                                        <span class="badge {{ $activity->status == 'Approved' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $activity->status }}
                                        </span>
                                    </td>
                                    <td>{{ $activity->created_at->format('M d, Y') }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.farmers.show', $activity->farmer) }}" class="btn btn-sm btn-light border">Details</a>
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
    .bg-light-primary { background: rgba(13, 110, 253, 0.1); }
    .bg-light-success { background: rgba(25, 135, 84, 0.1); }
    .bg-light-warning { background: rgba(255, 152, 0, 0.1); }
    .bg-light-info { background: rgba(13, 202, 240, 0.1); }
    .bg-primary-subtle { background: #e7f1ff; }
    .bg-success-subtle { background: #e1f5ea; }
    .bg-warning-subtle { background: #fff4e6; }
</style>

@push('scripts')
<script>
    const ctx = document.getElementById('registrationChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Farmer Onboarding',
                data: [12, 19, 3, 5, 2, 13],
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection
