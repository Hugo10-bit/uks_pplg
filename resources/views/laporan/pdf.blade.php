<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pelayanan UKS</title>
    <style>
        @page {
            margin: 25px 30px;
            size: a4 landscape;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.3;
        }
        .header {
            border-bottom: 2px solid #b91c1c;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .header table {
            width: 100%;
        }
        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #991b1b;
            text-transform: uppercase;
        }
        .school-name {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }
        .subtitle {
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }
        .report-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .period-info {
            text-align: center;
            font-size: 9px;
            color: #475569;
            margin-bottom: 12px;
        }
        table.table-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        table.table-data th {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 5px 4px;
            text-align: left;
            font-weight: bold;
            color: #334155;
            text-transform: uppercase;
            font-size: 8px;
        }
        table.table-data td {
            border: 1px solid #cbd5e1;
            padding: 5px 4px;
            vertical-align: top;
        }
        .summary-box {
            margin-bottom: 10px;
            padding: 6px 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }
        .signatures {
            width: 100%;
            margin-top: 25px;
        }
        .signature-cell {
            width: 35%;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <!-- Header Kop Surat -->
    <div class="header">
        <table>
            <tr>
                <td style="width: 10%; text-align: center;">
                    <div style="font-size: 28px; color: #dc2626; font-weight: bold;">[ + ]</div>
                </td>
                <td style="width: 90%; text-align: center;">
                    <div class="title">UNIT KESEHATAN SEKOLAH (UKS)</div>
                    <div class="school-name">SMK TELKOM BANJARBARU</div>
                    <div class="subtitle">Jl. Pangeran Suriansyah No. 56, Kel. Mentaos, Kec. Banjarbaru Utara, Kota Banjarbaru, Kalsel 70711</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Judul Laporan -->
    <div class="report-title">LAPORAN REKAPITULASI PELAYANAN MEDIS UKS</div>
    <div class="period-info">
        Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
    </div>

    <!-- Ringkasan Singkat -->
    <div class="summary-box">
        <strong>Ringkasan Periode Ini:</strong> 
        Total Kunjungan Siswa: <strong>{{ $totalKunjungan }} kali</strong> | 
        Total Obat & P3K Digunakan: <strong>{{ $totalObatTerpakai }} unit</strong>
    </div>

    <!-- Tabel Data Rekapitulasi -->
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 25px; text-align: center;">No</th>
                <th style="width: 75px;">Tanggal & Waktu</th>
                <th style="width: 60px;">NIS</th>
                <th style="width: 110px;">Nama Siswa</th>
                <th style="width: 65px;">Kelas</th>
                <th>Keluhan Siswa</th>
                <th>Diagnosa</th>
                <th style="width: 110px;">Obat Diberikan</th>
                <th style="width: 40px; text-align: center;">Qty</th>
                <th>Tindakan Pertolongan</th>
                <th style="width: 75px;">Status Akhir</th>
                <th style="width: 75px;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungans as $index => $k)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                <td>{{ $k->siswa->nis ?? '-' }}</td>
                <td><strong>{{ $k->siswa->nama ?? '-' }}</strong></td>
                <td>{{ $k->siswa->kelas ?? '-' }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->diagnosa ?? '-' }}</td>
                <td>{{ $k->obat->nama_obat ?? '-' }}</td>
                <td style="text-align: center;">{{ $k->jumlah_obat }} {{ $k->obat->satuan ?? 'pcs' }}</td>
                <td>{{ $k->tindakan ?? '-' }}</td>
                <td>{{ $k->status }}</td>
                <td>{{ $k->petugas->name ?? 'Petugas UKS' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="text-align: center; padding: 15px;">
                    Tidak ada transaksi kunjungan pada periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Pengesahan -->
    <table class="signatures">
        <tr>
            <td class="signature-cell">
                Mengetahui,<br>
                Kepala Sekolah SMK Telkom Banjarbaru,
                <br><br><br><br>
                <strong>Drs. H. Pangeran Syarif, M.Pd</strong><br>
                <span>NIP. 19750812 200212 1 003</span>
            </td>
            <td style="width: 30%;"></td>
            <td class="signature-cell">
                Banjarbaru, {{ now()->translatedFormat('d F Y') }}<br>
                Koordinator Unit Kesehatan Sekolah,
                <br><br><br><br>
                <strong>Ns. Dewi Anggraini, S.Kep</strong><br>
                <span>NIP. 19880415 201403 2 004</span>
            </td>
        </tr>
    </table>

</body>
</html>
