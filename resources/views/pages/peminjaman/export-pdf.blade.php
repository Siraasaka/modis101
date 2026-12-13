<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Peminjaman Kendaraan</title>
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
            font-size: 9px;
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

        .status-dipinjam {
            color: #FF8000;
            font-weight: bold;
        }

        .status-selesai {
            color: green;
            font-weight: bold;
        }

        .summary {
            margin-top: 20px;
            font-size: 11px;
            border: 1px solid #000;
            padding: 10px;
            background-color: #f9f9f9;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">LAPORAN DATA PEMINJAMAN KENDARAAN</div>
        <div class="subtitle">MODIS101 - SISTEM MANAJEMEN KENDARAAN</div>
        <div class="info">Tanggal Export: {{ date('d-m-Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 12%;">Nama Peminjam</th>
                <th style="width: 7%;">NIP</th>
                <th style="width: 8%;">Pangkat</th>
                <th style="width: 10%;">Jabatan</th>
                <th style="width: 8%;">Unit Kerja</th>
                <th style="width: 6%;">NUP</th>
                <th style="width: 7%;">No. Polisi</th>
                <th style="width: 8%;">Lokasi Tujuan</th>
                <th style="width: 6%;">Tgl Pinjam</th>
                <th style="width: 6%;">Tgl Kembali</th>
                <th style="width: 10%;">Keperluan</th>
                <th style="width: 7%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_peminjam }}</td>
                    <td class="text-center">{{ $item->nip ?? '-' }}</td>
                    <td>{{ $item->pangkat ?? '-' }}</td>
                    <td>{{ $item->jabatan ?? '-' }}</td>
                    <td>{{ $item->unit_kerja ?? '-' }}</td>
                    <td class="text-center">{{ $item->kendaraan ? $item->kendaraan->nup : '-' }}</td>
                    <td class="text-center">{{ $item->kendaraan ? $item->kendaraan->nomor_polisi : '-' }}</td>
                    <td>{{ $item->lokasi_tujuan ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->tanggal_pinjam ? date('d-m-Y', strtotime($item->tanggal_pinjam)) : '-' }}
                    </td>
                    <td class="text-center">
                        {{ $item->tanggal_kembali ? date('d-m-Y', strtotime($item->tanggal_kembali)) : '-' }}
                    </td>
                    <td>{{ $item->keperluan ?? '-' }}</td>
                    <td class="text-center">
                        @if ($item->status_pinjam == 'dipinjam')
                            <span class="status-dipinjam">Dipinjam</span>
                        @elseif($item->status_pinjam == 'selesai')
                            <span class="status-selesai">Selesai</span>
                        @else
                            {{ $item->status_pinjam }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Section -->
    <div class="summary">
        <strong>Ringkasan Data Peminjaman:</strong>
        <div class="summary-row">
            <span>Total Peminjaman:</span>
            <span>{{ $data->count() }} record</span>
        </div>
        <div class="summary-row">
            <span>Status Dipinjam:</span>
            <span>{{ $data->where('status_pinjam', 'dipinjam')->count() }} kendaraan</span>
        </div>
        <div class="summary-row">
            <span>Status Selesai:</span>
            <span>{{ $data->where('status_pinjam', 'selesai')->count() }} peminjaman</span>
        </div>
    </div>

    <div class="footer">
        <p>Laporan dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
        <p>Dokumen ini dihasilkan oleh Sistem Informasi Manajemen Kendaraan</p>
    </div>
</body>

</html>
