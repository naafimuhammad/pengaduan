<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Laporan | REPORT.HUB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f4f4f5; /* Abu-abu sangat muda untuk layar */
            margin: 0;
            padding: 40px;
            color: #18181b;
        }

        .print-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .header-print {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #18181b;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .brand-logo h2 {
            margin: 0;
            font-weight: 800;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        .brand-logo p {
            margin: 5px 0 0;
            font-size: 0.85rem;
            color: #71717a;
        }

        .meta-info {
            text-align: right;
            font-size: 0.85rem;
            color: #71717a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            text-align: left;
            background: #fafafa;
            color: #18181b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 15px;
            border: 1px solid #e4e4e7;
        }

        td {
            padding: 15px;
            border: 1px solid #e4e4e7;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .status-text {
            font-weight: 600;
            text-transform: capitalize;
        }

        /* Tombol Kontrol (Hanya muncul di layar) */
        .controls {
            max-width: 900px;
            margin: 0 auto 20px auto;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-print {
            background: #18181b;
            color: white;
            border: none;
        }

        .btn-back {
            background: white;
            color: #18181b;
            border: 1px solid #e4e4e7;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .print-container {
                box-shadow: none;
                padding: 0;
                width: 100%;
            }
            .controls {
                display: none;
            }
            /* Hilangkan margin default browser saat print */
            @page {
                margin: 2cm;
            }
        }
    </style>
</head>
<body>

<div class="controls">
    <button class="btn btn-print" onclick="window.print()">Print / Save PDF</button>
    <a href="/admin" class="btn btn-back">Kembali</a>
</div>

<div class="print-container">
    <div class="header-print">
        <div class="brand-logo">
            <h2>Laporan Pengaduan</h2>
            <p>Sistem Pengaduan Masyarakat Terpadu</p>
        </div>
        <div class="meta-info">
            Dicetak pada: <br>
            <strong>{{ date('d F Y') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Isi Laporan</th>
                <th style="width: 30%;">Status Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>{{ $d->isi_laporan }}</td>
                <td>
                    <span class="status-text">
                        @if($d->status == '0') Belum 
                        @else {{ $d->status }} 
                        @endif
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>