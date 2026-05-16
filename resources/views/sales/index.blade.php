@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Sales Tracking</h2>
            <p class="text-muted small mb-0">Record and monitor revenue from value-added products</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSaleModal">
            <i class="fas fa-cart-plus me-2"></i> Record New Sale
        </button>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Product Name</th>
                        <th>Qty Sold</th>
                        <th>Price / Unit</th>
                        <th>Total Amount</th>
                        <th>Sale Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded p-2 me-3"><i class="fas fa-tag text-muted"></i></div>
                                <div class="fw-bold text-dark">{{ $sale->product->name }}</div>
                            </div>
                        </td>
                        <td><div class="fw-500">{{ $sale->quantity }} units</div></td>
                        <td>₹{{ number_format($sale->sale_price, 2) }}</td>
                        <td><div class="fw-bold text-success">₹{{ number_format($sale->total_amount, 2) }}</div></td>
                        <td><div class="small text-muted">{{ $sale->sale_date->format('M d, Y') }}</div></td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Remove this sale record?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5">No sales recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $sales->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="addSaleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="{{ route('admin.sales.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold px-3 pt-3">Record New Sale</h5>
                    <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Select Product</label>
                        <select name="product_id" class="form-select border shadow-sm" style="border-radius: 10px;" required>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (Price: ₹{{ $product->market_price }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Quantity</label><input type="number" name="quantity" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Price Per Unit (₹)</label><input type="number" step="0.01" name="sale_price" class="form-control" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sale Date</label>
                        <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Record Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
