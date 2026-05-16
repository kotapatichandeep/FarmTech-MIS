@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Value-Added Products</h2>
            <p class="text-muted small mb-0">Monitor agricultural processing and product inventory</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus-circle me-2"></i> Add Product
        </button>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Product Info</th>
                        <th>Raw Material</th>
                        <th>Processing</th>
                        <th>Quantity</th>
                        <th>Market Price</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $product->name }}</div>
                                    <div class="text-muted small">Type: {{ $product->value_added_product }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $product->raw_material }}</span></td>
                        <td><span class="badge bg-info-subtle text-info border-info">{{ $product->processing_type }}</span></td>
                        <td><div class="fw-bold">{{ $product->quantity }}</div></td>
                        <td><div class="fw-bold text-success">₹{{ number_format($product->market_price, 2) }}</div></td>
                        <td class="text-end pe-4">
                            @if(Auth::user()->role === 'admin')
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Delete this product?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                            @else
                                <span class="text-muted small">View Only</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="{{ route(Auth::user()->role . '.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold px-3 pt-3">Add Value-Added Product</h5>
                    <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label small fw-bold text-muted">Product Name</label><input type="text" name="name" class="form-control" placeholder="e.g. Tomato Sauce" required></div>
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Raw Material</label><input type="text" name="raw_material" class="form-control" placeholder="e.g. Tomato" required></div>
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Product Type</label><input type="text" name="value_added_product" class="form-control" placeholder="e.g. Pickle" required></div>
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Quantity</label><input type="text" name="quantity" class="form-control" placeholder="e.g. 50 kg" required></div>
                        <div class="col-md-6"><label class="form-label small fw-bold text-muted">Market Price (₹)</label><input type="number" step="0.01" name="market_price" class="form-control" required></div>
                        <div class="col-12"><label class="form-label small fw-bold text-muted">Processing Type</label><input type="text" name="processing_type" class="form-control" placeholder="e.g. Fermentation" required></div>
                        <div class="col-12"><label class="form-label small fw-bold text-muted">Product Image</label><input type="file" name="image" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-info-subtle { background: #e0f7fa; }
    .border-info { border-color: #b2ebf2 !important; }
</style>
@endsection
