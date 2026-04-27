@extends('reports.layout')

@section('title', 'Laporan Harian')

@section('content')
<!-- Filter Bar -->
<div class="filter-form">
    <form method="GET" action="{{ route('reports.daily') }}" class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ $date }}" max="{{ now()->toDateString() }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i> Tampilkan
            </button>
        </div>
        <div class="col ms-auto">
            <div class="text-end text-muted small">
                <i class="bi bi-calendar3 me-1"></i>
                <strong>{{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM Y') }}</strong>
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
                        <div class="stat-label">Omzet Total</div>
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
                        <div class="stat-label">Modal</div>
                        <div class="stat-value text-info">Rp {{ number_format($totalModal, 0, ',', '.') }}</div>
                        <div class="stat-detail">Biaya produksi menu</div>
                    </div>
                    <div class="icon bg-info bg-opacity-10 text-info ms-2">
                        <i class="bi bi-box-seam"></i>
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
                        <div class="stat-detail">Operasional harian</div>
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
                        <div class="stat-value {{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }}
                        </div>
                        <div class="stat-detail">
                            @if($totalPenjualan > 0)
                            Margin: {{ number_format(($labaBersih / $totalPenjualan) * 100, 1) }}%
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

<!-- Hourly Chart -->
<div class="row g-2 mb-3">
    <div class="col-lg-8">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-bar-chart-line"></i> Penjualan per Jam</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card table-card h-100">
            <div class="card-header">
                <h5><i class="bi bi-tags"></i> Kategori Terlaris</h5>
            </div>
            <div class="card-body">
                @forelse($topCategories as $cat)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold">{{ $cat->name }}</span>
                        <span class="badge bg-light text-dark">{{ $cat->total_qty }} porsi</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        @php
                            $maxQty = $topCategories->max('total_qty') ?: 1;
                            $percentage = ($cat->total_qty / $maxQty) * 100;
                        @endphp
                        <div class="progress-bar" role="progressbar" 
                             style="width: {{ $percentage }}%; background-color: {{ $cat->color ?? '#6c757d' }};" 
                             aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="text-end small text-muted mt-1">
                        Rp {{ number_format($cat->total_sales, 0, ',', '.') }}
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-tag d-block mb-2 fs-2"></i>
                    <p>Belum ada data kategori</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Sold Items Details -->
<div class="card table-card mb-3">
    <div class="card-header">
        <h5><i class="bi bi-list-ul"></i> Detail Penjualan Item</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama Menu</th>
                    <th class="text-center">Jumlah Terjual</th>
                    <th class="text-end">Total Penjualan</th>
                    <th class="text-center" style="width: 150px;">Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalQtyAll = $allSoldItems->sum('total_qty');
                    $maxItemQty = $allSoldItems->max('total_qty') ?: 1;
                @endphp
                @forelse($allSoldItems as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="fw-semibold">{{ $item->name }}</span></td>
                    <td class="text-center">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3">{{ $item->total_qty }} porsi</span>
                    </td>
                    <td class="text-end fw-semibold">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ ($item->total_qty / $maxItemQty) * 100 }}%"></div>
                            </div>
                            <span class="ms-2 small text-muted" style="min-width: 35px;">
                                {{ number_format(($item->total_qty / ($totalQtyAll ?: 1)) * 100, 0) }}%
                            </span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state py-5">
                        <i class="bi bi-inbox d-block mb-2 fs-2"></i>
                        <p>Belum ada data penjualan item hari ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($allSoldItems->count() > 0)
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="2" class="text-end">TOTAL</td>
                    <td class="text-center">{{ $totalQtyAll }} porsi</td>
                    <td class="text-end text-success">Rp {{ number_format($allSoldItems->sum('total_sales'), 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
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
                    <th>Waktu</th>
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
                    <td><span class="badge bg-light text-dark">{{ $trx->created_at->format('H:i') }}</span></td>
                    <td>{{ $trx->user->name }}</td>
                    <td>
                        @foreach($trx->items as $item)
                        <div class="small">{{ $item->menu->name }} <span class="text-muted">×{{ $item->qty }}</span></div>
                        @endforeach
                    </td>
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
                    <th>Order ID</th>
                    <th>Meja</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th>Items</th>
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
                    <td><span class="badge bg-light text-dark">{{ $order->created_at->format('H:i') }}</span></td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        <span class="badge {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $order->status === 'paid' ? 'Lunas' : 'Aktif' }}
                        </span>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                        <div class="small">{{ $item->menu->name }} <span class="text-muted">×{{ $item->qty }}</span></div>
                        @endforeach
                    </td>
                    <td class="text-end fw-semibold text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($order->paid, 0, ',', '.') }}</td>
                    <td class="text-end {{ $order->change > 0 ? 'text-success' : 'text-muted' }}">Rp {{ number_format($order->change, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state">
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
                    <th>Nama</th>
                    <th>Catatan</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                <tr>
                    <td><strong>{{ $exp->name }}</strong></td>
                    <td class="text-muted small">{{ $exp->note ?? '-' }}</td>
                    <td class="text-end fw-semibold text-danger">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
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
const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
const hourlyData = @json($hourlySales);

const hours = Array.from({length: 24}, (_, i) => `${String(i).padStart(2, '0')}:00`);
const salesData = hours.map((_, i) => {
    const found = hourlyData.find(h => h.hour === i);
    return found ? found.total : 0;
});

const gradient = hourlyCtx.createLinearGradient(0, 0, 0, 250);
gradient.addColorStop(0, 'rgba(16, 185, 129, 0.8)');
gradient.addColorStop(1, 'rgba(16, 185, 129, 0.2)');

new Chart(hourlyCtx, {
    type: 'bar',
    data: {
        labels: hours,
        datasets: [{
            label: 'Penjualan',
            data: salesData,
            backgroundColor: gradient,
            borderColor: 'rgb(16, 185, 129)',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false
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
                        return index % 3 === 0 ? hours[index] : '';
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
