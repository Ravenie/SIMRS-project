
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekam Medis</title>

    <style>
        @page {
            size: A4;
            margin: 18mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #17365d;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #17365d;
            font-size: 20px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 11px;
        }

        h4 {
            background: #edf2f7;
            padding: 8px;
            margin: 18px 0 10px;
            color: #17365d;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 6px 5px;
            vertical-align: top;
        }

        .label {
            width: 180px;
            font-weight: bold;
        }

        .content {
            border: 1px solid #ccc;
            padding: 10px;
            min-height: 45px;
            white-space: pre-wrap;
        }

        .signature {
            margin-top: 45px;
            text-align: right;
        }

        .signature p {
            margin-bottom: 65px;
        }

        .print-button {
            margin-bottom: 20px;
            padding: 9px 16px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

<button class="print-button" onclick="window.print()">
    Cetak / Simpan PDF
</button>

<div class="header">
    <h2>REKAM MEDIS PASIEN</h2>
    <p>SISTEM INFORMASI MANAJEMEN RUMAH SAKIT (SIMRS)</p>
</div>

<h4>IDENTITAS PASIEN</h4>

<table>
    <tr>
        <td class="label">Nomor Rekam Medis</td>
        <td>: <?= esc($rekamMedis['no_rm'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Nama Pasien</td>
        <td>: <?= esc($rekamMedis['nama_pasien'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Jenis Kelamin</td>
        <td>: <?= esc($rekamMedis['jenis_kelamin'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Lahir</td>
        <td>: <?= !empty($rekamMedis['tanggal_lahir']) ? date('d-m-Y', strtotime($rekamMedis['tanggal_lahir'])) : '-' ?></td>
    </tr>
    <tr>
        <td class="label">Alamat</td>
        <td>: <?= esc($rekamMedis['alamat'] ?? '-') ?></td>
    </tr>
</table>

<h4>INFORMASI PEMERIKSAAN</h4>

<table>
    <tr>
        <td class="label">Tanggal Pemeriksaan</td>
        <td>: <?= !empty($rekamMedis['tanggal_pemeriksaan']) ? date('d-m-Y H:i', strtotime($rekamMedis['tanggal_pemeriksaan'])) : '-' ?></td>
    </tr>
    <tr>
        <td class="label">Poli</td>
        <td>: <?= esc($rekamMedis['nama_poli'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Dokter Pemeriksa</td>
        <td>: <?= esc($rekamMedis['nama_dokter'] ?? '-') ?></td>
    </tr>
</table>

<h4>HASIL PEMERIKSAAN</h4>

<table>
    <tr>
        <td class="label">Tekanan Darah</td>
        <td>: <?= esc($rekamMedis['tekanan_darah'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Suhu Tubuh</td>
        <td>: <?= esc($rekamMedis['suhu'] ?? '-') ?> °C</td>
    </tr>
    <tr>
        <td class="label">Berat Badan</td>
        <td>: <?= esc($rekamMedis['berat_badan'] ?? '-') ?> kg</td>
    </tr>
    <tr>
        <td class="label">Tinggi Badan</td>
        <td>: <?= esc($rekamMedis['tinggi_badan'] ?? '-') ?> cm</td>
    </tr>
</table>

<h4>KELUHAN</h4>
<div class="content"><?= esc($rekamMedis['keluhan'] ?? '-') ?></div>

<h4>DIAGNOSIS</h4>
<div class="content"><?= esc($rekamMedis['diagnosis'] ?? '-') ?></div>

<h4>TINDAKAN</h4>
<div class="content"><?= esc($rekamMedis['tindakan'] ?? '-') ?></div>

<h4>CATATAN TAMBAHAN</h4>
<div class="content"><?= esc($rekamMedis['catatan'] ?? '-') ?></div>

<div class="signature">
    <p>Dokter Pemeriksa,</p>
    <strong><?= esc($rekamMedis['nama_dokter'] ?? '-') ?></strong>
</div>

</body>
</html>
