<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi UKS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 20px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 14px; text-align: center; }
        .title { font-size: 14px; font-weight: bold; color: #2563eb; }
        .report-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 4px; }
        .period { text-align: center; font-size: 10px; color: #64748b; margin-bottom: 14px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; }
        table.data th { background: #f1f5f9; font-weight: bold; }
        .summary { margin-bottom: 14px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">UNIT KESEHATAN SEKOLAH (UKS)</div>
    </div>

    <div class="report-title">LAPORAN REKAPITULASI KUNJUNGAN & PEMBERIAN OBAT UKS</div>
    <div class="period">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>

    <div class="summary">
        Total Kunjungan: <strong>{{ $totalKunjungan }}</strong> &nbsp;|&nbsp;
        Total Obat Diberikan: <strong>{{ $totalObatTerpakai }}</strong>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 18%;">Nama Siswa</th>
                <th style="width: 12%;">Kelas</th>
                <th style="width: 27%;">Keluhan</th>
                <th style="width: 14%;">Obat</th>
                <th style="width: 10%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungans as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                <td>{{ $k->siswa->nama ?? '-' }}</td>
                <td>{{ $k->siswa->kelas ?? '-' }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat ?? '-' }}</td>
                <td>{{ $k->jumlah_obat }} {{ $k->obat->satuan ?? '' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data kunjungan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
