
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Poli</h3>
            <p class="text-muted mb-0">
                Kelola daftar poli pelayanan rumah sakit.
            </p>
        </div>

        <a href="<?= site_url('poli/tambah') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Poli
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Poli</th>
                            <th>Nama Poli</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($poli)): ?>
                            <?php $no = 1; ?>

                            <?php foreach ($poli as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <span class="fw-semibold">
                                            <?= esc($row['kode_poli']) ?>
                                        </span>
                                    </td>

                                    <td><?= esc($row['nama_poli']) ?></td>

                                    <td><?= esc($row['lokasi'] ?? '-') ?></td>

                                    <td>
                                        <?php if ($row['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">
                                                Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Tidak Aktif
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="<?= site_url('poli/edit/' . $row['id_poli']) ?>"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="<?= site_url('poli/hapus/' . $row['id_poli']) ?>"
                                              method="post"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus poli ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data poli.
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
