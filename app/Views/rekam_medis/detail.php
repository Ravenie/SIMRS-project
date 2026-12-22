
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Detail Rekam Medis</h3>
            <p class="text-muted mb-0">
                Informasi lengkap riwayat pemeriksaan pasien.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= site_url('rekam-medis') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="<?= site_url('rekam-medis/cetak/' . $rekamMedis['id_rekam_medis']) ?>"
               target="_blank"
               class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>
                Cetak Rekam Medis
            </a>
        </div>
    </div>

    <!-- IDENTITAS PASIEN -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-person-vcard me-2"></i>
            Identitas Pasien
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Rekam Medis</small>
                    <div class="fw-semibold">
                        <?= esc($rekamMedis['no_rm']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Pasien</small>
                    <div class="fw-semibold">
                        <?= esc($rekamMedis['nama_pasien']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Jenis Kelamin</small>
                    <div>
                        <?= esc($rekamMedis['jenis_kelamin'] ?: '-') ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Lahir</small>
                    <div>
                        <?= !empty($rekamMedis['tanggal_lahir'])
                            ? date('d-m-Y', strtotime($rekamMedis['tanggal_lahir']))
                            : '-' ?>
                    </div>
                </div>

                <div class="col-12 mb-2">
                    <small class="text-muted">Alamat</small>
                    <div>
                        <?= esc($rekamMedis['alamat'] ?: '-') ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- INFORMASI PEMERIKSAAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-hospital me-2"></i>
            Informasi Pemeriksaan
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Pemeriksaan</small>
                    <div class="fw-semibold">
                        <?= date('d-m-Y H:i', strtotime($rekamMedis['tanggal_pemeriksaan'])) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Dokter Pemeriksa</small>
                    <div class="fw-semibold">
                        <?= esc($rekamMedis['nama_dokter']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Poli</small>
                    <div>
                        <?= esc($rekamMedis['nama_poli']) ?>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <small class="text-muted">Keluhan Pasien</small>
                    <div class="p-3 bg-light rounded mt-1">
                        <?= nl2br(esc($rekamMedis['keluhan'] ?: '-')) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- TANDA VITAL -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-heart-pulse me-2"></i>
            Tanda Vital dan Pengukuran Tubuh
        </div>

        <div class="card-body">
            <div class="row text-center">

                <div class="col-md-3 col-6 mb-3">
                    <div class="p-3 bg-light rounded h-100">
                        <small class="text-muted">Tekanan Darah</small>
                        <h5 class="fw-bold mt-2">
                            <?= esc($rekamMedis['tekanan_darah'] ?: '-') ?>
                        </h5>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="p-3 bg-light rounded h-100">
                        <small class="text-muted">Suhu Tubuh</small>
                        <h5 class="fw-bold mt-2">
                            <?= $rekamMedis['suhu'] !== null
                                ? esc($rekamMedis['suhu']) . ' °C'
                                : '-' ?>
                        </h5>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="p-3 bg-light rounded h-100">
                        <small class="text-muted">Berat Badan</small>
                        <h5 class="fw-bold mt-2">
                            <?= $rekamMedis['berat_badan'] !== null
                                ? esc($rekamMedis['berat_badan']) . ' kg'
                                : '-' ?>
                        </h5>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="p-3 bg-light rounded h-100">
                        <small class="text-muted">Tinggi Badan</small>
                        <h5 class="fw-bold mt-2">
                            <?= $rekamMedis['tinggi_badan'] !== null
                                ? esc($rekamMedis['tinggi_badan']) . ' cm'
                                : '-' ?>
                        </h5>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- HASIL PEMERIKSAAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-clipboard2-pulse me-2"></i>
            Hasil Pemeriksaan
        </div>

        <div class="card-body">

            <div class="mb-4">
                <label class="text-muted small">Diagnosis</label>
                <div class="p-3 bg-light rounded mt-1">
                    <?= nl2br(esc($rekamMedis['diagnosis'] ?: '-')) ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="text-muted small">Tindakan Medis</label>
                <div class="p-3 bg-light rounded mt-1">
                    <?= nl2br(esc($rekamMedis['tindakan'] ?: '-')) ?>
                </div>
            </div>

            <div>
                <label class="text-muted small">Catatan Tambahan</label>
                <div class="p-3 bg-light rounded mt-1">
                    <?= nl2br(esc($rekamMedis['catatan'] ?: '-')) ?>
                </div>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
