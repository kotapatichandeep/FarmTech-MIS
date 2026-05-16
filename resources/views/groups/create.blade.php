@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Register New Group</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route(Auth::user()->role . '.groups.index') }}" class="text-success text-decoration-none fw-bold">Groups</a></li>
                <li class="breadcrumb-item active">New Registration</li>
            </ol>
        </nav>
    </div>

    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-5">
            <form action="{{ route(Auth::user()->role . '.groups.store') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Group Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Unity SHG" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Group Type</label>
                        <select name="type" class="form-select border shadow-sm @error('type') is-invalid @enderror">
                            <option value="SHG" {{ old('type') == 'SHG' ? 'selected' : '' }}>SHG (Self Help Group)</option>
                            <option value="FPG" {{ old('type') == 'FPG' ? 'selected' : '' }}>FPG (Farmer Producer Group)</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">District</label>
                        <input type="text" name="district" class="form-control @error('district') is-invalid @enderror" value="{{ old('district') }}" placeholder="Enter district" required>
                        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Number of Members</label>
                        <input type="number" name="member_count" class="form-control @error('member_count') is-invalid @enderror" value="{{ old('member_count') }}" placeholder="e.g. 15" required>
                        @error('member_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 mb-2">
                        <label class="form-label small fw-bold text-muted">Primary Product Category</label>
                        <input type="text" name="product_category" class="form-control @error('product_category') is-invalid @enderror" value="{{ old('product_category') }}" placeholder="e.g. Millets Processing, Dairy Products" required>
                        @error('product_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2">Register Group</button>
                    <a href="{{ route(Auth::user()->role . '.groups.index') }}" class="btn btn-light border px-4 py-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

