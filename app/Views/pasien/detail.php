
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien - SIMRS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .detail-card {
            border: none;
            border-radius: 12px;
        }

        .label-data {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .value-data {
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Pasien</h3>
            <p class="text-muted mb-0">Informasi lengkap data pasien</p>
        </div>

        <a href="<?= site_url('pasien') ?>" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm detail-card">
        <div class="card-body p-4">

            <div class="mb-4">
                <span class="badge bg-primary fs-6">
                    <?= esc($pasien['no_rm']) ?>
                </span>
            </div>

            <h5 class="fw-bold mb-4">Identitas Pasien</h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="label-data">Nama Pasien</div>
                    <div class="value-data">
                        <?= esc($pasien['nama_pasien']) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-data">Jenis Kelamin</div>
                    <div class="value-data">
                        <?= esc($pasien['jenis_kelamin']) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-data">Tanggal Lahir</div>
                    <div class="value-data">
                        <?= esc($pasien['tanggal_lahir']) ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-data">Nomor HP</div>
                    <div class="value-data">
                        <?= esc($pasien['no_hp']) ?>
                    </div>
                </div>

                <div class="col-12">
                    <div class="label-data">Alamat</div>
                    <div class="value-data">
                        <?= esc($pasien['alamat']) ?>
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="<?= site_url('pasien/edit/'.$pasien['id_pasien']) ?>"
                   class="btn btn-warning">
                    Edit Data Pasien
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
