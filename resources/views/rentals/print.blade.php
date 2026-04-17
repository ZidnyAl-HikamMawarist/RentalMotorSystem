<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Peminjaman Motor</h2>
        <p>Dicetak Pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Motor</th>
                <th>Penyewa</th>
                <th>Tgl Sewa</th>
                <th>Tgl Kembali</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentals as $index => $rental)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $rental->bike->name ?? '-' }} ({{ $rental->bike->plate_number ?? '-' }})</td>
                    <td>
                        {{ $rental->user->name ?? '-' }}
                        <br><small>{{ $rental->user->email ?? '' }}</small>
                    </td>
                    <td>{{ $rental->start_date->format('d M Y') }}</td>
                    <td>{{ $rental->end_date->format('d M Y') }}</td>
                    <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($rental->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Penerima,</p>
        <br><br><br>
        <p>(______________________)</p>
    </div>
</body>

</html>