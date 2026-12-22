
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Pengguna</h4>
            <p class="text-muted mb-0">
                Daftar akun pengguna sistem SIMRS.
            </p>
        </div>

        <a href="<?= site_url('pengguna/tambah') ?>"
           class="btn btn-primary">
            <i class="bi bi-person-plus"></i>
            Tambah Pengguna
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
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role / Jabatan</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($pengguna)): ?>
                            <?php $no = 1; ?>

                            <?php foreach ($pengguna as $user): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($user['nama']) ?></td>
                                    <td><?= esc($user['username']) ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($user['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= esc($user['created_at']) ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('pengguna/edit/' . $user['id_user']) ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <form action="<?= site_url('pengguna/hapus/' . $user['id_user']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengguna ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada pengguna.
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
