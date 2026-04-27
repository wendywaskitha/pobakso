@extends('reports.layout')

@section('title', 'Laporan Bulanan')

@section('content')
<!-- Filter Bar -->
<div class="filter-form">
    <form method="GET" action="{{ route('reports.monthly') }}" class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label">Bulan</label>
            <input type="month" name="month" class="form-control" value="{{ $month }}" max="{{ now()->format('Y-m') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i> Tampilkan
            </button>
        </div>
        <div class="col ms-auto">
            <div class="text-end text-muted small">
                <i class="bi bi-calendar-month me-1"></i>
                <strong>{{ \Carbon\Carbon::parse($month . '-01')->isoFormat('MMMM Y') }}</strong>
            </div>
        </div>
    </form>
</div>

<!-- Stats Cards -->
<div class="row g-2 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Omzet Bulan Ini</div>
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
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Laba Kotor</div>
                        <div class="stat-value text-info">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
                        <div class="stat-detail">Omzet - Modal</div>
                    </div>
                    <div class="icon bg-info bg-opacity-10 text-info ms-2">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Pengeluaran</div>
                        <div class="stat-value text-warning">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                        <div class="stat-detail">Operasional bulanan</div>
                    </div>
                    <div class="icon bg-warning bg-opacity-10 text-warning ms-2">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="stat-label">Laba Bersih</div>
                        @php $margin = $totalPenjualan > 0 ? round(($labaBersih / $totalPenjualan) * 100, 1) : 0; @endphp
                        <div class="stat-value {{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }}
                        </div>
                        <div class="stat-detail">
                            Margin: <strong class="{{ $margin >= 20 ? 'text-success' : ($margin >= 10 ? 'text-warning' : 'text-danger') }}">{{ $margin }}%</strong>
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

<!-- Daily Sales Chart -->
<div class="card table-card mb-3">
    <div class="card-header">
        <h5><i class="bi bi-graph-up-arrow"></i> Penjualan Harian</h5>
    </div>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="dailyChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="card table-card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>
            <i class="bi bi-trophy"></i>
            Top 10 Produk Terlaris
        </h5>
        <span class="badge bg-warning text-dark"><i class="bi bi-star me-1"></i>Best Seller</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px">#</th>
                    <th>Menu</th>
                    <th class="text-center">Terjual</th>
                    <th class="text-end">Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groupedProducts as $index => $product)
                <tr>
                    <td>
                        @if($index === 0)
                        <span class="badge bg-warning text-dark"><i class="bi bi-1-circle"></i></span>
                        @elseif($index === 1)
                        <span class="badge bg-secondary"><i class="bi bi-2-circle"></i></span>
                        @elseif($index === 2)
                        <span class="badge bg-danger"><i class="bi bi-3-circle"></i></span>
                        @else
                        <span class="text-muted">{{ $index + 1 }}</span>
                        @endif
                    </td>
                    <td><strong>{{ $product->menu->name ?? 'Menu Dihapus' }}</strong></td>
                    <td class="text-center"><span class="badge bg-success">{{ $product->total_qty }}</span></td>
                    <td class="text-end fw-semibold text-success">Rp {{ number_format($product->total_sales, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="bi bi-trophy d-block mb-2"></i>
                        <p>Tidak ada produk terjual bulan ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Transactions Table -->
<div class="card table-card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>
            <i class="bi bi-bag"></i>
            Transaksi Take Away
        </h5>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-success">{{ $transactions->total() }}</span>
            <span class="text-muted small">Hal. {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</span>
        </div>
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
                        <p>Tidak ada transaksi take away</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-light border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi
            </div>
            <nav>
                {{ $transactions->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>
    @endif
</div>

<!-- Dine-In Orders Table -->
<div class="card table-card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>
            <i class="bi bi-cup-hot"></i>
            Order Dine-In
        </h5>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-warning text-dark">{{ $dineInOrders->total() }}</span>
            <span class="text-muted small">Hal. {{ $dineInOrders->currentPage() }} dari {{ $dineInOrders->lastPage() }}</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Meja</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Bayar</th>
                    <th class="text-end">Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dineInOrders as $order)
                <tr>
                    <td><strong class="text-primary">#{{ $order->id }}</strong></td>
                    <td><span class="badge bg-warning text-dark"><i class="bi bi-shop me-1"></i>{{ $order->table->nomor_meja }}</span></td>
                    <td><span class="badge bg-light text-dark">{{ $order->created_at->format('d M Y, H:i') }}</span></td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $order->status === 'paid' ? 'Lunas' : 'Aktif' }}
                        </span>
                    </td>
                    <td class="text-end fw-semibold text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($order->paid, 0, ',', '.') }}</td>
                    <td class="text-end {{ $order->change > 0 ? 'text-success' : 'text-muted' }}">Rp {{ number_format($order->change, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <i class="bi bi-inbox d-block mb-2"></i>
                        <p>Tidak ada order dine-in</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dineInOrders->hasPages())
    <div class="card-footer bg-light border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Menampilkan {{ $dineInOrders->firstItem() ?? 0 }} - {{ $dineInOrders->lastItem() ?? 0 }} dari {{ $dineInOrders->total() }} order
            </div>
            <nav>
                {{ $dineInOrders->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>
    @endif
</div>

<!-- Expenses -->
@if($expenses->total() > 0)
<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>
            <i class="bi bi-credit-card-2-back"></i>
            Pengeluaran
        </h5>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-danger">{{ $expenses->total() }}</span>
            <span class="text-muted small">Hal. {{ $expenses->currentPage() }} dari {{ $expenses->lastPage() }}</span>
        </div>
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
    @if($expenses->hasPages())
    <div class="card-footer bg-light border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Menampilkan {{ $expenses->firstItem() ?? 0 }} - {{ $expenses->lastItem() ?? 0 }} dari {{ $expenses->total() }} pengeluaran
            </div>
            <nav>
                {{ $expenses->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>
    @endif
</div>
@endif
@endsection

@push('scripts')
<script>
const dailyCtx = document.getElementById('dailyChart').getContext('2d');
const dailySales = @json($dailySales);
const dailyTransactions = @json($dailyTransactions);
const labels = @json($labels);

const gradient = dailyCtx.createLinearGradient(0, 0, 0, 250);
gradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
gradient.addColorStop(1, 'rgba(16, 185, 129, 0.02)');

new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Penjualan',
            data: dailySales,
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
                        return index % 5 === 0 ? labels[index] : '';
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
