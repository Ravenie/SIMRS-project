
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Rekam Medis</h3>
            <p class="text-muted mb-0">
                Riwayat pemeriksaan dan diagnosis pasien.
            </p>
        </div>

        <a href="<?= site_url('rekam-medis/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Rekam Medis
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- PENCARIAN -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form action="<?= site_url('rekam-medis') ?>" method="get">
                <div class="row g-2">

                    <div class="col-md-9">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari No. RM, nama pasien, dokter, atau diagnosis..."
                            value="<?= esc($keyword ?? '') ?>"
                        >
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="<?= site_url('rekam-medis') ?>"
                           class="btn btn-secondary flex-fill">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL REKAM MEDIS -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-journal-medical me-2"></i>
                    Daftar Riwayat Pemeriksaan
                </h5>

                <span class="badge bg-primary p-2">
                    Total: <?= count($rekamMedis) ?> data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Keluhan</th>
                            <th>Tekanan Darah</th>
                            <th>Suhu</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Diagnosis</th>
                            <th>Tindakan</th>
                            <th>Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($rekamMedis)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($rekamMedis as $row): ?>
                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td class="text-nowrap">
                                        <?= date('d-m-Y H:i', strtotime($row['tanggal_pemeriksaan'])) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['no_rm']) ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= esc($row['nama_pasien']) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['nama_dokter']) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= esc($row['nama_poli']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc($row['keluhan'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($row['tekanan_darah'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <?= $row['suhu'] !== null
                                            ? esc($row['suhu']) . ' °C'
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= $row['berat_badan'] !== null
                                            ? esc($row['berat_badan']) . ' kg'
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= $row['tinggi_badan'] !== null
                                            ? esc($row['tinggi_badan']) . ' cm'
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= esc($row['diagnosis'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($row['tindakan'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($row['catatan'] ?: '-') ?>
                                    </td>

                                    <!-- TOMBOL AKSI -->
                                    <td class="text-center text-nowrap">

                                        <a href="<?= site_url('rekam-medis/detail/' . $row['id_rekam_medis']) ?>"
                                           class="btn btn-sm btn-info text-white mb-1">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>

                                        <a href="<?= site_url('rekam-medis/edit/' . $row['id_rekam_medis']) ?>"
                                           class="btn btn-sm btn-warning mb-1">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Edit
                                        </a>

                                    </td>

                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="15" class="text-center text-muted py-4">
                                    <i class="bi bi-search fs-3 d-block mb-2"></i>

                                    <?php if (!empty($keyword)): ?>
                                        Data rekam medis dengan kata kunci
                                        "<strong><?= esc($keyword) ?></strong>"
                                        tidak ditemukan.
                                    <?php else: ?>
                                        Belum ada riwayat rekam medis.
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
