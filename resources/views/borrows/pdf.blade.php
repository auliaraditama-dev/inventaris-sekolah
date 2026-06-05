<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Peminjaman #{{ $borrow->id }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo img {
            max-width: 120px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #1e3a8a;
        }

        .header span {
            font-size: 12px;
            color: #555;
        }

        .info {
            margin-bottom: 15px;
        }

        .info span {
            display: block;
            margin-bottom: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: left;
        }

        th {
            background-color: #e0e7ff;
            font-weight: bold;
            font-size: 12px;
        }

        td {
            font-size: 11px;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            font-weight: bold;
            text-align: center;
        }

        .status-borrowed {
            background-color: #cfe2ff;
            color: #084298;
            font-weight: bold;
            text-align: center;
        }

        .status-returned {
            background-color: #d1e7dd;
            color: #0f5132;
            font-weight: bold;
            text-align: center;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #842029;
            font-weight: bold;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #555;
        }

        .signature {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        .signature div {
            width: 45%;
            text-align: center;
        }

        .signature div span {
            display: block;
            margin-top: 60px;
            border-top: 1px solid #000;
        }
    </style>
</head>

<body>

    {{-- Logo --}}
    <div class="logo">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo Sekolah/Instansi">
    </div>

    <div class="header">
        <h2>Struk Peminjaman</h2>
        <span>ID: {{ $borrow->id }}</span>
    </div>

    <div class="info">
        <span><strong>User:</strong> {{ $borrow->user->name }}</span>
        <span><strong>Tanggal Pinjam:</strong> {{ $borrow->borrowed_at->format('d/m/Y') }}</span>
        <span><strong>Tanggal Kembali:</strong> {{ $borrow->returned_at?->format('d/m/Y') ?? '-' }}</span>
        <span><strong>Status:</strong>
            <span class="status-{{ $borrow->status }}">{{ ucfirst($borrow->status) }}</span>
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($borrow->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->item->name ?? '-' }}</td>
                    <td>{{ $item->amount }}</td>
                    <td>{{ ucfirst($item->condition) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature">
        <div>
            Petugas <span></span>
        </div>
        <div>
            Peminjam <span></span>
        </div>
    </div>

    <div class="footer">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>

</html>
