<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rekap Tahunan - {{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin: 20px 0;
            color: #1D4ED8;
            /* biru profesional */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #E0F2FE;
            /* header biru pastel */
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #F9FAFB;
            /* stripe ringan */
        }

        .status-approved {
            background-color: #DCFCE7;
            color: #166534;
            font-weight: bold;
            text-align: center;
        }

        .status-pending {
            background-color: #FEF9C3;
            color: #78350F;
            font-weight: bold;
            text-align: center;
        }

        .status-rejected {
            background-color: #FECACA;
            color: #991B1B;
            font-weight: bold;
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: right;
            color: #555;
        }

        /* optional untuk halaman A4 */
        @page {
            margin: 20mm;
        }
    </style>
</head>

<body>
    <h2>Rekap Tahunan Inventaris Sekolah - {{ $tahun }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($data as $borrows)
                @foreach ($borrows as $borrow)
                    <tr>
                        @if ($loop->first)
                            <td rowspan="{{ count($borrows) }}">{{ $no++ }}</td>
                            <td rowspan="{{ count($borrows) }}">{{ $borrow->user_name ?? '-' }}</td>
                        @endif
                        <td>{{ $borrow->item_name ?? '-' }}</td>
                        <td>{{ $borrow->amount ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrow->borrowed_at ?? $borrow->created_at)->format('d/m/Y') }}
                        </td>
                        @if ($loop->first)
                            <td class="{{ $borrow->status == 'approved' ? 'status-approved' : ($borrow->status == 'pending' ? 'status-pending' : 'status-rejected') }}"
                                rowspan="{{ count($borrows) }}">
                                {{ ucfirst($borrow->status) }}
                            </td>
                            <td rowspan="{{ count($borrows) }}">{{ $borrow->note ?? '-' }}</td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
    </div>
</body>

</html>
