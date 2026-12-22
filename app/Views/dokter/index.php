
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Data Dokter</h3>
            <p class="text-muted mb-0">
                Kelola data dokter dan poli tempat praktik.
            </p>
        </div>

        <a href="<?= site_url('dokter/tambah') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Dokter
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

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Dokter</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Poli</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($dokter)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dokter as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($row['nama_dokter']) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['jenis_kelamin']) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['no_hp'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= esc($row['nama_poli']) ?>
                                        </span>
                                    </td>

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

                                    <td class="text-center text-nowrap">

                                        <a href="<?= site_url('dokter/edit/' . $row['id_dokter']) ?>"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="<?= site_url('dokter/hapus/' . $row['id_dokter']) ?>"
                                              method="post"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data dokter ini?')">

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
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Belum ada data dokter.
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
