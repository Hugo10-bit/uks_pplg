<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan UKS - {{ $kunjungan->siswa->nama ?? 'Siswa' }}</title>
    <style>
        @page {
            margin: 20px 30px;
            size: a5 landscape;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #b91c1c;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header table {
            width: 100%;
        }
        .title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            color: #991b1b;
            margin-bottom: 1px;
            text-transform: uppercase;
        }
        .subtitle {
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }
        .doc-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 6px;
            margin-bottom: 2px;
            color: #0f172a;
        }
        .doc-no {
            text-align: center;
            font-size: 9px;
            color: #64748b;
            margin-bottom: 10px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.data-table td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .label {
            width: 25%;
            font-weight: bold;
            color: #475569;
        }
        .colon {
            width: 2%;
        }
        .value {
            width: 73%;
        }
        .box-resep {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            padding: 8px 12px;
            margin: 8px 0;
            border-radius: 4px;
        }
        .box-title {
            font-weight: bold;
            font-size: 10px;
            color: #b91c1c;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .signature-table {
            width: 100%;
            margin-top: 15px;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <!-- Kop Surat Resmi -->
    <div class="header">
        <table>
            <tr>
                <td style="width: 15%; text-align: center;">
                    <div style="font-size: 26px; color: #dc2626; font-weight: bold;">[ + ]</div>
                </td>
                <td style="width: 85%; text-align: center;">
                    <div class="title">UNIT KESEHATAN SEKOLAH (UKS)</div>
                    <div style="font-size: 11px; font-weight: bold; color: #1e293b;">SMK TELKOM BANJARBARU</div>
                    <div class="subtitle">Jl. Pangeran Suriansyah No. 56, Mentaos, Banjarbaru Utara, Kalimantan Selatan 70711</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Judul Dokumen -->
    <div class="doc-title">SURAT KETERANGAN PEMERIKSAAN & RESEP OBAT UKS</div>
    <div class="doc-no">Nomor: {{ str_pad($kunjungan->id, 4, '0', STR_PAD_LEFT) }}/UKS-SMK/{{ $kunjungan->tanggal_kunjungan->format('m/Y') }}</div>

    <!-- Data Pasien Siswa -->
    <table class="data-table">
        <tr>
            <td class="label">Nama Siswa</td>
            <td class="colon">:</td>
            <td class="value"><strong>{{ $kunjungan->siswa->nama ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label">NIS / Kelas</td>
            <td class="colon">:</td>
            <td class="value">{{ $kunjungan->siswa->nis ?? '-' }} / {{ $kunjungan->siswa->kelas ?? '-' }} ({{ $kunjungan->siswa->jurusan ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label">Waktu Pemeriksaan</td>
            <td class="colon">:</td>
            <td class="value">{{ $kunjungan->tanggal_kunjungan->translatedFormat('l, d F Y') }} — Pukul {{ $kunjungan->tanggal_kunjungan->format('H:i') }} WITA</td>
        </tr>
        <tr>
            <td class="label">Keluhan Siswa</td>
            <td class="colon">:</td>
            <td class="value">{{ $kunjungan->keluhan }}</td>
        </tr>
        <tr>
            <td class="label">Diagnosa Sementara</td>
            <td class="colon">:</td>
            <td class="value">{{ $kunjungan->diagnosa ?? 'Pemeriksaan Kesehatan Umum' }}</td>
        </tr>
        <tr>
            <td class="label">Tindakan Pertolongan</td>
            <td class="colon">:</td>
            <td class="value">{{ $kunjungan->tindakan ?? 'Istirahat dan observasi' }}</td>
        </tr>
    </table>

    <!-- Resep Obat yang Diberikan -->
    <div class="box-resep">
        <div class="box-title">&#128138; Resep / Obat yang Diberikan:</div>
        <table style="width: 100%; font-size: 10px;">
            <tr>
                <td style="width: 50%;">
                    <strong>{{ $kunjungan->obat->nama_obat ?? '-' }}</strong> ({{ $kunjungan->obat->jenis_obat ?? '-' }})
                </td>
                <td style="width: 20%; text-align: center;">
                    Jumlah: <strong>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? 'pcs' }}</strong>
                </td>
                <td style="width: 30%;">
                    Aturan: <em>{{ $kunjungan->keterangan_dosis ?? 'Sesuai anjuran' }}</em>
                </td>
            </tr>
        </table>
    </div>

    <!-- Keterangan Status Akhir -->
    <p style="margin: 4px 0; font-size: 10px;">
        <strong>Status / Rekomendasi:</strong> Siswa tersebut dinyatakan <strong>{{ $kunjungan->status }}</strong>.
    </p>

    <!-- Tanda Tangan -->
    <table class="signature-table">
        <tr>
            <td class="signature-box" style="width: 50%;">
                <br>
                Siswa yang bersangkutan,
                <br><br><br><br>
                <strong>( {{ $kunjungan->siswa->nama ?? 'Siswa' }} )</strong>
            </td>
            <td class="signature-box" style="width: 50%;">
                Banjarbaru, {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}<br>
                Petugas Pemeriksa UKS,
                <br><br><br><br>
                <strong>( {{ $kunjungan->petugas->name ?? 'Petugas UKS' }} )</strong>
            </td>
        </tr>
    </table>

</body>
</html>
