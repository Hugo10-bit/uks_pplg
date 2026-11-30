<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan UKS #{{ $kunjungan->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 14px; text-align: center; }
        .title { font-size: 14px; font-weight: bold; color: #2563eb; }
        .doc-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 4px; }
        .doc-no { text-align: center; font-size: 10px; color: #64748b; margin-bottom: 14px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.info td { padding: 5px 6px; vertical-align: top; }
        table.info td.label { width: 30%; font-weight: bold; color: #475569; }
        .signature { width: 100%; margin-top: 24px; }
        .signature td { width: 50%; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">UNIT KESEHATAN SEKOLAH (UKS)</div>
    </div>

    <div class="doc-title">SURAT KETERANGAN KUNJUNGAN & PEMBERIAN OBAT</div>
    <div class="doc-no">Nomor: {{ str_pad($kunjungan->id, 4, '0', STR_PAD_LEFT) }}/UKS/{{ $kunjungan->tanggal_kunjungan->format('m/Y') }}</div>

    <table class="info">
        <tr>
            <td class="label">Tanggal Kunjungan</td>
            <td>: {{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }} WITA</td>
        </tr>
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $kunjungan->siswa->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kelas / Jurusan</td>
            <td>: {{ $kunjungan->siswa->kelas ?? '-' }} / {{ $kunjungan->siswa->jurusan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Keluhan</td>
            <td>: {{ $kunjungan->keluhan }}</td>
        </tr>
        <tr>
            <td class="label">Obat Diberikan</td>
            <td>: {{ $kunjungan->obat->nama_obat ?? '-' }} ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? '' }})</td>
        </tr>
    </table>

    <table class="signature">
        <tr>
            <td>
                Siswa,<br><br><br><br>
                <strong>( {{ $kunjungan->siswa->nama ?? 'Siswa' }} )</strong>
            </td>
            <td>
                {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}<br>
                Petugas UKS,<br><br><br><br>
                <strong>( Petugas UKS )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
