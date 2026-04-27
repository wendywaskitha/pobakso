<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Print - {{ $printer->printer_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            #receipt { 
                width: {{ $printer->paper_width == 80 ? '80mm' : '58mm' }}; 
                margin: 0;
                padding: 5mm;
            }
            body { background: white; margin: 0; padding: 0; }
        }
        body { background: #f3f4f6; font-family: 'Courier New', monospace; padding: 2rem; }
        #receipt {
            background: white;
            max-width: {{ $printer->paper_width == 80 ? '300px' : '220px' }};
            margin: 0 auto;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .status-badge {
            position: fixed;
            top: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
        }
    </style>
</head>
<body>

<div class="status-badge no-print">
    <div class="alert alert-info shadow-sm">
        <i class="bi bi-info-circle me-2"></i>
        Jika printer Bluetooth sudah terkoneksi ke Laptop/HP, namanya akan muncul di daftar printer saat Anda klik tombol Cetak.
    </div>
</div>

<div id="receipt">
    <div style="border-bottom: 2px dashed #000; padding-bottom: 1rem; margin-bottom: 1rem;">
        <h4 style="margin: 0;">TEST PRINT</h4>
        <small>{{ $printer->printer_name }}</small>
    </div>

    <div style="text-align: left; font-size: 0.85rem; margin-bottom: 1rem;">
        <div>Waktu: {{ now()->format('d/m/Y H:i:s') }}</div>
        <div>Koneksi: {{ strtoupper($printer->connection_type) }}</div>
        <div>Lebar: {{ $printer->paper_width }}mm</div>
    </div>

    <div style="border-bottom: 2px dashed #000; padding-bottom: 1rem; margin-bottom: 1rem; font-weight: bold;">
        PRINTER STATUS: ONLINE
    </div>

    <div style="font-size: 0.85rem;">
        <p>Jika Anda melihat pesan ini keluar dari printer, maka pengaturan sudah benar.</p>
        <p>*************************</p>
        <p>BAKSO YULIA POS SYSTEM</p>
        <p>*************************</p>
    </div>

    <div style="margin-top: 1rem;">
        @if($printer->footer_text)
            <small>{{ $printer->footer_text }}</small>
        @else
            <small>Terima Kasih</small>
        @endif
    </div>
</div>

<div class="text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-lg">
        <i class="bi bi-printer me-2"></i>Cetak Sekarang
    </button>
    <button onclick="window.close()" class="btn btn-outline-secondary btn-lg ms-2">
        Tutup
    </button>
</div>

</body>
</html>
