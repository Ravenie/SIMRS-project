
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Pengguna</h4>
            <p class="text-muted mb-0">Perbarui informasi akun pengguna SIMRS.</p>
        </div>

        <a href="<?= base_url('pengguna') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= base_url('pengguna/update/' . $pengguna['id_user']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= esc(old('nama', $pengguna['nama'])) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="<?= esc(old('username', $pengguna['username'])) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password Baru
                    </label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        minlength="8"
                        placeholder="Kosongkan jika tidak ingin mengganti password"
                    >
                    <small class="text-muted">
                        Isi hanya jika ingin mengganti password.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Role Pengguna</label>
                    <select name="role" class="form-select" required>
                        <option value="Admin"
                            <?= old('role', $pengguna['role']) == 'Admin' ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="Petugas Pendaftaran"
                            <?= old('role', $pengguna['role']) == 'Petugas Pendaftaran' ? 'selected' : '' ?>>
                            Petugas Pendaftaran
                        </option>

                        <option value="Petugas Poli"
                            <?= old('role', $pengguna['role']) == 'Petugas Poli' ? 'selected' : '' ?>>
                            Petugas Poli
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="<?= base_url('pengguna') ?>" class="btn btn-light">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
