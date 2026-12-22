
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Jadwal Praktik Dokter</h3>
            <p class="text-muted mb-0">
                Daftar jadwal praktik dokter berdasarkan poli.
            </p>
        </div>

        <a href="<?= site_url('jadwal-dokter/tambah') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Jadwal
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Dokter</th>
                            <th>Poli</th>
                            <th>Hari</th>
                            <th>Jam Praktik</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($jadwal)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($jadwal as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold">
                                        <?= esc($row['nama_dokter']) ?>
                                    </td>
                                    <td><?= esc($row['nama_poli']) ?></td>
                                    <td><?= esc($row['hari']) ?></td>
                                    <td>
                                        <?= date('H:i', strtotime($row['jam_mulai'])) ?>
                                        -
                                        <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] === 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Libur</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= esc($row['keterangan'] ?: '-') ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="<?= site_url('jadwal-dokter/edit/' . $row['id_jadwal']) ?>"
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="<?= site_url('jadwal-dokter/hapus/' . $row['id_jadwal']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada jadwal praktik dokter.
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
