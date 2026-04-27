<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Meja #{{ $table->nomor_meja }} - POS Bakso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #receipt, #receipt * {
                visibility: visible;
            }
            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: {{ ($printer->paper_width ?? 58) }}mm;
                margin: 0;
                padding: 2mm;
            }
            .no-print {
                display: none !important;
            }
        }

        body {
            background: #f3f4f6;
            font-family: 'Courier New', monospace;
        }

        #receipt {
            background: white;
            max-width: {{ ($printer->paper_width ?? 58) == 80 ? '300px' : '220px' }};
            margin: 20px auto;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 13px;
        }

        .receipt-total {
            border-top: 2px dashed #333;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
        }

        .receipt-footer {
            text-align: center;
            border-top: 2px dashed #333;
            padding-top: 10px;
            margin-top: 10px;
        }

        .btn-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div id="receipt">
        <!-- Header -->
        <div class="receipt-header">
            @if($printer && $printer->header_text)
                <div style="white-space: pre-line;" class="receipt-title">{{ $printer->header_text }}</div>
            @else
                <div class="receipt-title">POS BAKSO YULIA</div>
            @endif
            <div class="small">Meja #{{ $table->nomor_meja }}</div>
            <div class="small">{{ now()->format('d/m/Y H:i:s') }}</div>
        </div>

        <!-- Items -->
        <div>
            @foreach($items as $item)
                <div class="receipt-item">
                    <span>{{ $item->menu->name }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="small text-muted">
                    {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                </div>
            @endforeach
        </div>

        <!-- Total -->
        <div class="receipt-total">
            <div class="receipt-item">
                <span>TOTAL</span>
                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-item">
                <span>DIBAYAR</span>
                <span>Rp {{ number_format($order->paid, 0, ',', '.') }}</span>
            </div>
            <div class="receipt-item" style="color: #059669; font-weight: bold;">
                <span>KEMBALIAN</span>
                <span>Rp {{ number_format($order->change, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="receipt-footer">
            @if($printer && $printer->footer_text)
                <div style="white-space: pre-line;" class="small">{{ $printer->footer_text }}</div>
            @else
                <div class="small">Terima kasih atas kunjungan Anda!</div>
            @endif
            <div class="small mt-2">Kasir: {{ auth()->user()->name }}</div>
        </div>
    </div>

    <!-- Print Button -->
    <div class="btn-print no-print">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Cetak Struk
        </button>
        <a href="{{ route('kasir.mode') }}" class="btn btn-success mt-2">
            <i class="bi bi-plus-circle me-2"></i>Transaksi Baru
        </a>
    </div>

    <script>
        window.onload = function() { 
            window.print();
        }
    </script>
</body>
</html>
