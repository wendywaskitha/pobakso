<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaction->invoice_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            max-width: {{ ($printer->paper_width ?? 58) == 80 ? '300px' : '220px' }};
            margin: 2rem auto;
            background: white;
            padding: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .receipt-header h4 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .receipt-info {
            font-size: 0.85rem;
            margin: 0.5rem 0;
        }

        .receipt-items {
            border-bottom: 2px dashed #000;
            padding-bottom: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            margin: 0.3rem 0;
        }

        .receipt-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1rem;
            margin: 0.5rem 0;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.85rem;
        }

        .btn-print {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }
    </style>
</head>
<body>

<div id="receipt">
    <div class="receipt-header">
        @if($printer && $printer->header_text)
            <div style="white-space: pre-line;"><h4>{{ $printer->header_text }}</h4></div>
        @else
            <h4>🍜 POS BAKSO</h4>
            <small>Jalan Bakso No. 123</small>
            <small>Telp: 0812-3456-7890</small>
        @endif
    </div>

    <div class="receipt-info">
        <div><strong>{{ $transaction->invoice_code }}</strong></div>
        <div>{{ $transaction->created_at->isoFormat('dddd, DD MMMM YYYY') }}</div>
        <div>{{ $transaction->created_at->format('H:i:s') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
    </div>

    <div class="receipt-items">
        @foreach($transaction->items as $item)
        <div class="receipt-item">
            <div>
                {{ $item->menu->name }}<br>
                {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
            </div>
            <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
        </div>
        @endforeach
    </div>

    <div class="receipt-total">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>

    <div class="receipt-item">
        <span>Bayar</span>
        <span>Rp {{ number_format($transaction->paid, 0, ',', '.') }}</span>
    </div>

    <div class="receipt-item" style="font-weight: bold; color: #10b981;">
        <span>Kembalian</span>
        <span>Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
    </div>

    <div class="receipt-footer">
        @if($printer && $printer->footer_text)
            <div style="white-space: pre-line;">{{ $printer->footer_text }}</div>
        @else
            <p>✨ Terima kasih atas kunjungan Anda! ✨</p>
            <p><small>Selamat menikmati 🍜</small></p>
        @endif
        <hr style="border-top: 1px dashed #000;">
        <p><small>Simpan struk ini sebagai bukti pembayaran</small></p>
    </div>
</div>

<div class="btn-print no-print">
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
            </svg>
            Cetak Struk
        </button>
        <a href="{{ route('kasir.index') }}" class="btn btn-outline-secondary btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
            </svg>
            Transaksi Baru
        </a>
    </div>
</div>

<script>
    window.onload = function() { 
        window.print();
        // Optional: auto-close tab/window after print dialog is closed
        // window.onafterprint = function() { window.close(); }
    }
</script>

</body>
</html>
