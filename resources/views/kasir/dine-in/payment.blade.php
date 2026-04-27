<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Meja #{{ $table->nomor_meja }} - POS Bakso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .payment-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            padding: 32px;
        }

        .order-item {
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .btn-payment {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 18px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-payment:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        .quick-pay-btn {
            border: 2px solid #e5e7eb;
            background: white;
            padding: 10px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s;
            cursor: pointer;
        }

        .quick-pay-btn:hover {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .total-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            border-radius: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="payment-card">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="{{ route('kasir.dine-in.show', $table) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <span class="badge bg-warning text-dark fs-6">
                            <i class="bi bi-shop me-1"></i>Meja #{{ $table->nomor_meja }}
                        </span>
                    </div>

                    <!-- Total Display -->
                    <div class="total-display mb-4">
                        <div class="text-white-50 mb-2">Total yang harus dibayar</div>
                        <div class="display-4 fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-receipt me-2"></i>Detail Order
                        </h5>
                        @foreach($items as $item)
                            <div class="order-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="fw-bold">{{ $item->menu->name }}</div>
                                        <small class="text-muted">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                                    </div>
                                    <div class="fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                </div>
                                <div class="mt-1">
                                    <span class="badge {{ $item->status === 'pending' ? 'bg-warning text-dark' : 'bg-success' }}">
                                        {{ $item->status === 'pending' ? 'Menunggu' : 'Disajikan' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Payment Input -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Jumlah Pembayaran</label>
                        <input type="number" id="paidAmount" class="form-control form-control-lg" 
                               placeholder="Masukkan jumlah uang" min="0">
                    </div>

                    <!-- Quick Payment Buttons -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Pilih Nominal</label>
                        <div class="row g-2">
                            @php
                                $denominations = [1000, 2000, 5000, 10000, 20000, 50000, 100000];
                            @endphp
                            @foreach($denominations as $denom)
                                @if($denom >= $order->total)
                                    <div class="col-4 col-md-3">
                                        <button class="quick-pay-btn w-100" onclick="setPayment({{ $denom }})">
                                            💵 Rp {{ number_format($denom, 0, ',', '.') }}
                                        </button>
                                    </div>
                                @endif
                            @endforeach
                            @if($order->total > 0)
                                <div class="col-4 col-md-3">
                                    <button class="quick-pay-btn w-100" onclick="setPayment({{ $order->total }})">
                                        💵 Uang Pas
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Change Display -->
                    <div id="changeDisplay" class="alert alert-info d-none">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Kembalian:</span>
                            <span class="fs-4 fw-bold text-success" id="changeAmount">Rp 0</span>
                        </div>
                    </div>

                    <!-- Pay Button -->
                    <button class="btn-payment" id="btnPay" onclick="processPayment()" disabled>
                        <i class="bi bi-cash-coin me-2"></i>
                        Proses Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const total = {{ $order->total }};
        let paid = 0;

        // Update payment input
        document.getElementById('paidAmount').addEventListener('input', function(e) {
            paid = parseInt(e.target.value) || 0;
            updatePaymentButton();
            updateChangeDisplay();
        });

        // Set payment amount
        function setPayment(amount) {
            document.getElementById('paidAmount').value = amount;
            paid = amount;
            updatePaymentButton();
            updateChangeDisplay();
        }

        // Update payment button state
        function updatePaymentButton() {
            const btn = document.getElementById('btnPay');
            btn.disabled = paid < total;
        }

        // Update change display
        function updateChangeDisplay() {
            const display = document.getElementById('changeDisplay');
            const changeEl = document.getElementById('changeAmount');
            
            if (paid >= total && paid > 0) {
                const change = paid - total;
                changeEl.textContent = `Rp ${change.toLocaleString('id-ID')}`;
                display.classList.remove('d-none');
                display.className = 'alert alert-success';
            } else if (paid > 0) {
                const kurang = total - paid;
                changeEl.textContent = `Kurang Rp ${kurang.toLocaleString('id-ID')}`;
                display.classList.remove('d-none');
                display.className = 'alert alert-danger';
            } else {
                display.classList.add('d-none');
            }
        }

        // Process payment
        function processPayment() {
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                html: `
                    <div class="text-start">
                        <p><strong>Total:</strong> Rp ${total.toLocaleString('id-ID')}</p>
                        <p><strong>Dibayar:</strong> Rp ${paid.toLocaleString('id-ID')}</p>
                        <p><strong>Kembalian:</strong> Rp ${(paid - total).toLocaleString('id-ID')}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Proses Pembayaran',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/kasir/dine-in/{{ $table->id }}/process-payment', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            paid: paid
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Berhasil!',
                                html: `
                                    <div class="text-start">
                                        <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                                        <p><strong>Kembalian:</strong> Rp ${data.change.toLocaleString('id-ID')}</p>
                                    </div>
                                `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="bi bi-printer me-1"></i> Cetak Struk',
                                cancelButtonText: 'Transaksi Baru',
                                confirmButtonColor: '#10b981',
                                cancelButtonColor: '#6b7280'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = `/kasir/dine-in/receipt/{{ $order->id }}`;
                                } else {
                                    window.location.href = '/kasir';
                                }
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Error', 'Terjadi kesalahan pada sistem', 'error');
                    });
                }
            });
        }
    </script>
</body>
</html>
