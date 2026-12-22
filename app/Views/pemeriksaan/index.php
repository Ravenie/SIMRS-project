
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Pemeriksaan Pasien</h3>
            <p class="text-muted mb-0">
                Daftar pasien dengan antrean yang sedang dipanggil untuk pemeriksaan.
            </p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard2-pulse me-2"></i>
                Daftar Antrean Pemeriksaan
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Antrean</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Kelamin</th>
                            <th>Poli</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($pasien)) : ?>

                            <?php foreach ($pasien as $i => $p) : ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($p['nomor_antrean']) ?>
                                        </span>
                                    </td>

                                    <td><?= esc($p['no_rm']) ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($p['nama_pasien']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['jenis_kelamin'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($p['jenis_layanan']) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= esc($p['status_antrean']) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <a href="<?= base_url('pemeriksaan/tambah/' . $p['id_antrean']) ?>"
                                            class="btn btn-sm btn-success">
                                            <i class="bi bi-clipboard-check me-1"></i>
                                            Periksa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Pasien yang Dipanggil
                                    </p>
                                    <small class="text-muted">
                                        Pasien akan muncul di sini setelah status antrean diubah menjadi Dipanggil.
                                    </small>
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
