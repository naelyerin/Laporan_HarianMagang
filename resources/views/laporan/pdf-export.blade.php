<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Magang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .status-approved {
            color: #28a745;
            font-weight: bold;
        }
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
        .status-rejected {
            color: #dc3545;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN MAGANG</h1>
        <p>Periode: {{ now()->format('d/m/Y') }}</p>
        <p>Dibuat oleh: {{ Auth::user()->name }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Keterangan</th>
                <th>File</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $index => $laporan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $laporan->kegiatan }}</td>
                    <td>{{ $laporan->keterangan ?? '-' }}</td>
                    <td>{{ $laporan->file_name ?? 'Tidak ada' }}</td>
                    <td class="status-{{ $laporan->status ?? 'pending' }}">
                        {{ ucfirst($laporan->status ?? 'pending') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis pada {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total laporan: {{ $laporans->count() }}</p>
    </div>
</body>
</html> 