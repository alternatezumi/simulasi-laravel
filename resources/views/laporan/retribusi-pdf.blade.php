<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Retribusi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            width: 33.33%;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .summary strong {
            display: block;
            font-size: 16px;
            margin-top: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        table.data th {
            background: #f2f2f2;
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            font-size: 9px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h1>LAPORAN RETRIBUSI PARKIR</h1>

    <div class="periode">
        Periode:
        {{ request('periode') ?: 'Semua Periode' }}

        @if(request('status'))
            | Status: {{ request('status') }}
        @endif
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Tagihan
                <strong>
                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                </strong>
            </td>

            <td>
                Total Lunas
                <strong>
                    Rp {{ number_format($totalLunas, 0, ',', '.') }}
                </strong>
            </td>

            <td>
                Total Belum Lunas
                <strong>
                    Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Referensi</th>
                <th>Titik Parkir</th>
                <th>Pemilik</th>
                <th>Ruas</th>
                <th>Periode</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Tanggal Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($tagihan as $item)
                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->kode_referensi }}
                    </td>

                    <td>
                        {{ $item->nama_titik }}
                    </td>

                    <td>
                        {{ $item->nama_pemilik ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nama_ruas ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->periode }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $item->status }}
                    </td>

                    <td class="center">
                        {{ $item->tanggal_bayar
                            ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">
                        Tidak ada data retribusi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada:
        {{ now()->format('d-m-Y H:i:s') }}
    </div>

</body>
</html>