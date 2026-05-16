@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Farmer Profile</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route(Auth::user()->role . '.farmers.index') }}" class="text-success text-decoration-none fw-bold">Farmers</a></li>
                <li class="breadcrumb-item active">{{ $farmer->name }}</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4">
        <div class="col-lg-4" data-aos="fade-right">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="mb-3 position-relative d-inline-block mx-auto">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($farmer->name) }}&background=198754&color=fff&size=128" class="rounded-circle shadow-sm" width="120" height="120">
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white border-2 rounded-circle p-2" title="Verified Profile"></span>
                </div>
                <h4 class="fw-bold text-dark mb-1">{{ $farmer->name }}</h4>
                <div class="badge bg-light text-dark border mb-3">Farmer ID: {{ $farmer->farmer_id }}</div>
                
                <div class="d-grid gap-2 mt-2">
                    <a href="{{ route(Auth::user()->role . '.farmers.edit', $farmer) }}" class="btn btn-warning text-white fw-bold py-2 shadow-sm"><i class="fas fa-edit me-2"></i> Edit Profile</a>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm mt-4 p-4">
                <h6 class="fw-bold text-muted small text-uppercase mb-3">Location Details</h6>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-map-marker-alt text-success me-3"></i>
                    <div>
                        <div class="small text-muted">Village</div>
                        <div class="fw-bold">{{ $farmer->village }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-city text-success me-3"></i>
                    <div>
                        <div class="small text-muted">District</div>
                        <div class="fw-bold">{{ $farmer->district }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8" data-aos="fade-left">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="fw-bold mb-0">Agricultural & Identity Profile</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4">
                                <div class="small text-muted mb-1">Mobile Number</div>
                                <div class="h6 fw-bold mb-0"><i class="fas fa-phone-alt text-success me-2"></i>{{ $farmer->mobile }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4">
                                <div class="small text-muted mb-1">Aadhaar Number</div>
                                <div class="h6 fw-bold mb-0"><i class="fas fa-id-card text-success me-2"></i>{{ $farmer->aadhaar_number }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4">
                                <div class="small text-muted mb-1">Land Holding</div>
                                <div class="h6 fw-bold mb-0"><i class="fas fa-vector-square text-success me-2"></i>{{ $farmer->land_area }} Acres</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4">
                                <div class="small text-muted mb-1">Primary Crop</div>
                                <div class="h6 fw-bold mb-0"><i class="fas fa-seedling text-success me-2"></i>{{ $farmer->crop_type }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-4">
                                <div class="small text-muted mb-1">Residential Address</div>
                                <div class="h6 fw-bold mb-0">{{ $farmer->address }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Activity or Scheme status -->
                    <div class="mt-5 pt-3">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">Enrolled Schemes</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead class="small text-muted">
                                    <tr><th>Scheme Name</th><th>Status</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($farmer->beneficiaries as $beneficiary)
                                    <tr>
                                        <td class="fw-bold">{{ $beneficiary->scheme->name }}</td>
                                        <td><span class="badge {{ $beneficiary->status == 'Approved' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $beneficiary->status }}</span></td>
                                        <td class="small">{{ $beneficiary->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3" class="text-center small py-3 text-muted">No schemes assigned yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
