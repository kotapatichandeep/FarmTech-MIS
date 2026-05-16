@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Group Details</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route(Auth::user()->role . '.groups.index') }}" class="text-success text-decoration-none fw-bold">Groups</a></li>
                <li class="breadcrumb-item active">Edit Group</li>
            </ol>
        </nav>
    </div>

    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-5">
            <form action="{{ route(Auth::user()->role . '.groups.update', $group) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-4">
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Group Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $group->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Group Type</label>
                        <select name="type" class="form-select border shadow-sm @error('type') is-invalid @enderror">
                            <option value="SHG" {{ old('type', $group->type) == 'SHG' ? 'selected' : '' }}>SHG</option>
                            <option value="FPG" {{ old('type', $group->type) == 'FPG' ? 'selected' : '' }}>FPG</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">District</label>
                        <input type="text" name="district" class="form-control @error('district') is-invalid @enderror" value="{{ old('district', $group->district) }}" required>
                        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label small fw-bold text-muted">Number of Members</label>
                        <input type="number" name="member_count" class="form-control @error('member_count') is-invalid @enderror" value="{{ old('member_count', $group->member_count) }}" required>
                        @error('member_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 mb-2">
                        <label class="form-label small fw-bold text-muted">Primary Product Category</label>
                        <input type="text" name="product_category" class="form-control @error('product_category') is-invalid @enderror" value="{{ old('product_category', $group->product_category) }}" required>
                        @error('product_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2">Update Group</button>
                    <a href="{{ route(Auth::user()->role . '.groups.index') }}" class="btn btn-light border px-4 py-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

