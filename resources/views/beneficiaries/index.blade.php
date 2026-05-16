@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Beneficiary Tracking</h2>
            <p class="text-muted small mb-0">Monitor scheme assignments and approval workflows</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route(Auth::user()->role . '.beneficiaries.index') }}" method="GET" class="d-flex">
                <select name="status" class="form-select form-select-sm border-0 shadow-sm me-2" onchange="this.form.submit()" style="border-radius: 10px;">
                    <option value="">All Statuses</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
            @if(Auth::user()->role === 'admin')
            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#assignModal" style="border-radius: 10px;">
                <i class="fas fa-plus me-1"></i> Assign Scheme
            </button>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Farmer Name</th>
                        <th>Scheme Name</th>
                        <th>Subsidy</th>
                        <th>Status</th>
                        <th>Date Assigned</th>
                        <th class="text-end pe-4">Manage Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beneficiaries as $beneficiary)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-3"><i class="fas fa-user text-muted"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $beneficiary->farmer->name }}</div>
                                    <div class="text-muted small">ID: {{ $beneficiary->farmer->farmer_id }}</div>
                                </div>
                            </div>
                        </td>
                        <td><div class="fw-500">{{ $beneficiary->scheme->name }}</div></td>
                        <td><div class="fw-bold text-success">₹{{ number_format($beneficiary->scheme->subsidy_amount, 2) }}</div></td>
                        <td>
                            @php
                                $statusClass = [
                                    'Approved' => 'bg-success',
                                    'Pending' => 'bg-warning text-dark',
                                    'Rejected' => 'bg-danger'
                                ][$beneficiary->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $statusClass }} px-3">{{ $beneficiary->status }}</span>
                        </td>
                        <td><div class="small text-muted">{{ $beneficiary->created_at->format('M d, Y') }}</div></td>
                        <td class="text-end pe-4">
                            <form action="{{ route(Auth::user()->role . '.beneficiaries.updateStatus', $beneficiary) }}" method="POST">
                                @csrf
                                <select name="status" class="form-select form-select-sm border shadow-sm" onchange="this.form.submit()" style="border-radius: 8px; min-width: 120px;">
                                    <option value="Pending" {{ $beneficiary->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Approved" {{ $beneficiary->status == 'Approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="Rejected" {{ $beneficiary->status == 'Rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5">No beneficiary records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $beneficiaries->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@if(Auth::user()->role === 'admin')
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="{{ route('admin.beneficiaries.assign') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold px-3 pt-3">Assign Scheme to Farmer</h5>
                    <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Select Farmer</label>
                        <select name="farmer_id" class="form-select border shadow-sm" style="border-radius: 10px;" required>
                            <option value="">Choose a farmer...</option>
                            @foreach($farmers as $farmer)
                                <option value="{{ $farmer->id }}">{{ $farmer->name }} (ID: {{ $farmer->farmer_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Select Scheme</label>
                        <select name="scheme_id" class="form-select border shadow-sm" style="border-radius: 10px;" required>
                            <option value="">Choose a scheme...</option>
                            @foreach($schemes as $scheme)
                                <option value="{{ $scheme->id }}">{{ $scheme->name }} (Subsidy: ₹{{ number_format($scheme->subsidy_amount, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Assign Now</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
    .fw-500 { font-weight: 500; }
</style>
@endsection
