<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Kendaraan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }

        .subtitle {
            font-size: 14px;
            margin: 5px 0 15px;
        }

        .info {
            font-size: 12px;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            padding: 8px 4px;
            text-align: center;
        }

        td {
            padding: 6px 4px;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            font-style: italic;
        }

        .status-tersedia {
            color: green;
            font-weight: bold;
        }

        .status-terpakai {
            color: blue;
            font-weight: bold;
        }

        .status-service {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">LAPORAN DATA KENDARAAN</div>
        <div class="subtitle">MODIS101 - SISTEM MANAJEMEN KENDARAAN</div>
        <div class="info">Tanggal Export: {{ date('d-m-Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 7%;">NUP</th>
                <th style="width: 8%;">Jenis</th>
                <th style="width: 10%;">Merek</th>
                <th style="width: 8%;">Nomor Polisi</th>
                <th style="width: 10%;">Nomor Rangka</th>
                <th style="width: 10%;">Nomor Mesin</th>
                <th style="width: 5%;">Tahun</th>
                <th style="width: 12%;">Nama Pemilik</th>
                <th style="width: 9%;">Tanggal Pajak</th>
                <th style="width: 8%;">STNK</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nup }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($item->jenis_kendaraan)) }}</td>
                    <td>{{ $item->merek_kendaraan }}</td>
                    <td>{{ $item->nomor_polisi }}</td>
                    <td>{{ $item->nomor_rangka }}</td>
                    <td>{{ $item->nomor_mesin }}</td>
                    <td class="text-center">{{ $item->tahun_pembuatan }}</td>
                    <td>{{ $item->nama_pemilik }}</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($item->pajak_jatuh_tempo)) }}</td>
                    <td class="text-center">{{ $item->stnk_kadaluarsa }}</td>
                    <td class="text-center">
                        @if ($item->status_kendaraan == 'tersedia')
                            <span class="status-tersedia">Tersedia</span>
                        @elseif($item->status_kendaraan == 'terpakai')
                            <span class="status-terpakai">Terpakai</span>
                        @elseif($item->status_kendaraan == 'service')
                            <span class="status-service">Service</span>
                        @else
                            {{ $item->status_kendaraan }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
        <p>Dokumen ini dihasilkan oleh Sistem Informasi Manajemen Kendaraan</p>
    </div>
</body>

</html>
