@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Onboard New Farmer</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route(Auth::user()->role . '.farmers.index') }}" class="text-success text-decoration-none fw-bold">Farmers</a></li>
                <li class="breadcrumb-item active">New Registration</li>
            </ol>
        </nav>
    </div>

    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-5">
            <form action="{{ route(Auth::user()->role . '.farmers.store') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Farmer ID</label><input type="text" name="farmer_id" class="form-control" value="{{ old('farmer_id') }}" placeholder="e.g. F-2026-001" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter full name" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Mobile Number</label><input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="10-digit mobile number" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Aadhaar Number</label><input type="text" name="aadhaar_number" class="form-control" value="{{ old('aadhaar_number') }}" placeholder="12-digit UID" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Land Area (Acres)</label><input type="text" name="land_area" class="form-control" value="{{ old('land_area') }}" placeholder="e.g. 5.5" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Primary Crop Type</label><input type="text" name="crop_type" class="form-control" value="{{ old('crop_type') }}" placeholder="e.g. Paddy, Cotton" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">Village</label><input type="text" name="village" class="form-control" value="{{ old('village') }}" required></div>
                    <div class="col-md-6"><label class="form-label small fw-bold text-muted">District</label><input type="text" name="district" class="form-control" value="{{ old('district') }}" required></div>
                    <div class="col-12"><label class="form-label small fw-bold text-muted">Permanent Address</label><textarea name="address" class="form-control" rows="3" placeholder="Enter complete address" required>{{ old('address') }}</textarea></div>
                </div>
                <div class="mt-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2">Complete Registration</button>
                    <a href="{{ route(Auth::user()->role . '.farmers.index') }}" class="btn btn-light border px-4 py-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
