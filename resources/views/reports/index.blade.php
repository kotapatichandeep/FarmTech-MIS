@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">MIS Analytics & Reports</h2>
            <p class="text-muted small mb-0">System-wide data visualization and statistical summaries</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light border shadow-sm btn-sm px-3"><i class="fas fa-download me-1"></i> Export PDF</button>
            <button class="btn btn-light border shadow-sm btn-sm px-3"><i class="fas fa-file-excel me-1"></i> Export CSV</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-lg-8" data-aos="fade-right">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="fw-bold mb-0">Sales Performance by Product</h5>
                </div>
                <div class="card-body" style="height: 350px; position: relative;">
                    <canvas id="salesReportChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Scheme Status -->
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="fw-bold mb-0">Scheme Approval Distribution</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-center" style="height: 350px; position: relative;">
                    <div style="height: 200px; position: relative;">
                        <canvas id="schemePieChart"></canvas>
                    </div>
                    <div class="mt-3">
                        @foreach($stats['beneficiary_status'] as $item)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2" style="width: 10px; height: 10px; background: {{ $item->status == 'Approved' ? '#198754' : ($item->status == 'Rejected' ? '#dc3545' : '#ffc107') }}"></div>
                                <span class="small fw-500">{{ $item->status }}</span>
                            </div>
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $item->count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- District Wise Farmers -->
        <div class="col-12" data-aos="fade-up">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="fw-bold mb-0">Farmer Concentration by District</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">District Name</th>
                                    <th>Total Farmers Registered</th>
                                    <th>Market Reach</th>
                                    <th class="text-end pe-4">Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['farmers_by_district'] as $item)
                                <tr>
                                    <td class="ps-4"><div class="fw-bold text-dark">{{ $item->district }}</div></td>
                                    <td><div class="h5 fw-bold mb-0">{{ $item->count }}</div></td>
                                    <td style="width: 300px;">
                                        @php
                                            $totalFarmers = array_sum(array_column($stats['farmers_by_district']->toArray(), 'count'));
                                            $percentage = $totalFarmers > 0 ? ($item->count / $totalFarmers) * 100 : 0;
                                        @endphp
                                        <div class="progress" style="height: 8px; border-radius: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 text-success"><i class="fas fa-caret-up me-1"></i> Growing</td>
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

@push('scripts')
<script>
    // Sales Bar Chart
    const salesCtx = document.getElementById('salesReportChart');
    new Chart(salesCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($stats['sales_by_product']->pluck('name')) !!},
            datasets: [{
                label: 'Total Revenue (₹)',
                data: {!! json_encode($stats['sales_by_product']->pluck('total')) !!},
                backgroundColor: 'rgba(25, 135, 84, 0.7)',
                borderRadius: 10,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });

    // Scheme Pie Chart
    const pieCtx = document.getElementById('schemePieChart');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($stats['beneficiary_status']->pluck('status')) !!},
            datasets: [{
                data: {!! json_encode($stats['beneficiary_status']->pluck('count')) !!},
                backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // Fix for AOS + Chart.js resize loop
    window.addEventListener('load', () => {
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 1000);
    });
</script>
@endpush
@endsection
