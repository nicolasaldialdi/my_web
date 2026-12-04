<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Project - PO. 27 Trans</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 24px;
        }
        .header {
            border-bottom: 3px solid #ff6600;
            padding-bottom: 10px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
            color: #111827;
        }
        .header span {
            color: #ff6600;
            font-weight: bold;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 11px;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #1f2937;
            color: #ffffff;
        }
        .no-print {
            margin-bottom: 16px;
        }
        .btn-print {
            background-color: #ff6600;
            color: #ffffff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <div>
            <h2>Laporan Data Project & Konten — <span>PO. 27 Trans</span></h2>
        </div>
        <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <div class="meta">
        Total Data: <strong>{{ $projects->count() }}</strong>
        @if (!empty($search))
            | Filter Pencarian: <strong>"{{ $search }}"</strong>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Title</th>
                <th>Kategori / Layanan</th>
                <th>Status</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $item->title }}</strong></td>
                    <td>{{ $item->technology ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data untuk dicetak.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>