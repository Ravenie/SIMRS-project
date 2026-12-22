
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Poli</h3>
        <p class="text-muted mb-0">
            Masukkan informasi poli baru.
        </p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= site_url('poli/simpan') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Kode Poli</label>
                    <input type="text"
                           name="kode_poli"
                           class="form-control"
                           value="<?= old('kode_poli') ?>"
                           placeholder="Contoh: PJ"
                           maxlength="10"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Poli</label>
                    <input type="text"
                           name="nama_poli"
                           class="form-control"
                           value="<?= old('nama_poli') ?>"
                           placeholder="Masukkan nama poli"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="<?= old('lokasi') ?>"
                           placeholder="Contoh: Lantai 2">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <a href="<?= site_url('poli') ?>"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Poli
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
