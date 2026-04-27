@extends('reports.layout')

@section('title', 'Laporan Laba Rugi')

@section('content')
<!-- Filter Bar -->
<div class="filter-form">
    <form method="GET" action="{{ route('reports.profit-loss') }}" class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}" max="{{ $dateTo }}">
        </div>
        <div class="col-auto">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" max="{{ now()->toDateString() }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i> Tampilkan
            </button>
        </div>
        <div class="col ms-auto">
            <div class="text-end text-muted small">
                <i class="bi bi-calendar-range me-1"></i>
                <strong>{{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</strong>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="row g-2 mb-3">
    <div class="col-6 col-lg-4">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Total Penjualan</div>
                        <div class="stat-value text-success">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                        <div class="stat-detail">
                            <span class="text-muted">TA:</span> Rp {{ number_format($totalPenjualanTakeAway, 0, ',', '.') }}
                            <span class="mx-1">·</span>
                            <span class="text-muted">DI:</span> Rp {{ number_format($totalPenjualanDineIn, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="icon bg-success bg-opacity-10 text-success ms-2">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Total Biaya</div>
                        <div class="stat-value text-info">Rp {{ number_format($totalModal + $totalPengeluaran, 0, ',', '.') }}</div>
                        <div class="stat-detail">
                            <span class="text-muted">Modal:</span> Rp {{ number_format($totalModal, 0, ',', '.') }}
                            <span class="mx-1">·</span>
                            <span class="text-muted">Ops:</span> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="icon bg-info bg-opacity-10 text-info ms-2">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Laba Bersih</div>
                        <div class="stat-value {{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }}
                        </div>
                        <div class="stat-detail">
                            Margin: <strong class="{{ $margin >= 20 ? 'text-success' : ($margin >= 10 ? 'text-warning' : 'text-danger') }}">{{ $margin }}%</strong>
                            @if($labaKotor > 0)
                            <span class="mx-1">·</span>
                            <span class="text-muted">Kotor:</span> Rp {{ number_format($labaKotor, 0, ',', '.') }}
                            @endif
                        </div>
                    </div>
                    <div class="icon {{ $labaBersih >= 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} ms-2">
                        <i class="bi bi-{{ $labaBersih >= 0 ? 'trending-up' : 'trending-down' }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profit Calculation Breakdown -->
<div class="card table-card mb-3">
    <div class="card-header">
        <h5><i class="bi bi-receipt-cutoff"></i> Perhitungan Laba Rugi</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <tbody>
                    <tr>
                        <td><strong class="text-success">(+)</strong> Penjualan</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;&nbsp;&nbsp;<strong class="text-danger">(-)</strong> Harga Pokok Penjualan (Modal)</td>
                        <td class="text-end text-danger">(Rp {{ number_format($totalModal, 0, ',', '.') }})</td>
                    </tr>
                    <tr class="bg-light">
                        <td><strong class="text-info">(=)</strong> <strong>Laba Kotor</strong></td>
                        <td class="text-end"><strong class="text-info">Rp {{ number_format($labaKotor, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;&nbsp;&nbsp;<strong class="text-danger">(-)</strong> Pengeluaran Operasional</td>
                        <td class="text-end text-danger">(Rp {{ number_format($totalPengeluaran, 0, ',', '.') }})</td>
                    </tr>
                    <tr class="{{ $labaBersih >= 0 ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }}">
                        <td><strong class="{{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}">(=)</strong> <strong>LABA BERSIH</strong></td>
                        <td class="text-end"><strong class="{{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 1.1rem;">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }} ({{ $margin }}%)
                        </strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Profit Trend Chart -->
<div class="card table-card mb-3">
    <div class="card-header">
        <h5><i class="bi bi-graph-up-arrow"></i> Tren Penjualan Harian</h5>
    </div>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="profitChart"></canvas>
        </div>
    </div>
</div>

<!-- Expense Breakdown -->
<div class="row g-2 mb-3">
    <div class="col-md-6">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-pie-chart-fill"></i> Breakdown Pengeluaran</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenseByCategory as $cat)
                        @php $pct = $totalPengeluaran > 0 ? round(($cat->total / $totalPengeluaran) * 100, 1) : 0; @endphp
                        <tr>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td class="text-end fw-semibold text-danger">Rp {{ number_format($cat->total, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <div class="progress flex-grow-1" style="height: 6px; max-width: 60px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="badge bg-warning text-dark" style="min-width: 45px;">{{ $pct }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="empty-state">
                                <i class="bi bi-credit-card d-block mb-2"></i>
                                <p>Tidak ada pengeluaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-list-ul"></i> Detail Pengeluaran</h5>
                <span class="badge bg-danger">{{ $expenses->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Catatan</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                        <tr>
                            <td><span class="badge bg-light text-dark">{{ $exp->date->format('d M Y') }}</span></td>
                            <td><strong>{{ $exp->name }}</strong></td>
                            <td class="text-muted small">{{ $exp->note ?? '-' }}</td>
                            <td class="text-end fw-semibold text-danger">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="bi bi-inbox d-block mb-2"></i>
                                <p>Tidak ada pengeluaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Transactions Table -->
<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>
            <i class="bi bi-bag"></i>
            Detail Transaksi
        </h5>
        <span class="badge bg-success">{{ $transactions->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Items</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Bayar</th>
                    <th class="text-end">Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td><strong class="text-primary">{{ $trx->invoice_code }}</strong></td>
                    <td><span class="badge bg-light text-dark">{{ $trx->created_at->format('d M Y, H:i') }}</span></td>
                    <td>{{ $trx->user->name }}</td>
                    <td><span class="text-muted small">{{ $trx->items->count() }} item</span></td>
                    <td class="text-end fw-semibold text-success">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($trx->paid, 0, ',', '.') }}</td>
                    <td class="text-end {{ $trx->change > 0 ? 'text-success' : 'text-muted' }}">Rp {{ number_format($trx->change, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bi bi-inbox d-block mb-2"></i>
                        <p>Tidak ada transaksi pada periode ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const profitCtx = document.getElementById('profitChart').getContext('2d');
const profitLabels = @json($profitLabels);
const profitData = @json($profitData);

const gradient = profitCtx.createLinearGradient(0, 0, 0, 250);
gradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
gradient.addColorStop(1, 'rgba(16, 185, 129, 0.02)');

new Chart(profitCtx, {
    type: 'line',
    data: {
        labels: profitLabels,
        datasets: [{
            label: 'Penjualan',
            data: profitData,
            backgroundColor: gradient,
            borderColor: 'rgb(16, 185, 129)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#fff',
            pointBorderColor: 'rgb(16, 185, 129)',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointHoverBackgroundColor: 'rgb(16, 185, 129)',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 8,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    font: {
                        size: 11,
                        weight: '500'
                    },
                    color: '#6b7280',
                    maxRotation: 0,
                    callback: function(value, index) {
                        return index % 5 === 0 ? profitLabels[index] : '';
                    }
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    font: {
                        size: 11,
                        weight: '500'
                    },
                    color: '#6b7280',
                    padding: 8,
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                        } else if (value >= 1000) {
                            return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                        }
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endpush
