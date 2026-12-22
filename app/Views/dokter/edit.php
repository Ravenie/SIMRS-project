
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Data Dokter</h3>
        <p class="text-muted mb-0">
            Perbarui informasi dokter.
        </p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="<?= site_url('dokter/update/' . $dokter['id_dokter']) ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text"
                           name="nama_dokter"
                           class="form-control"
                           value="<?= old('nama_dokter', $dokter['nama_dokter']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poli</label>
                    <select name="id_poli" class="form-select" required>
                        <?php foreach ($poli as $row): ?>
                            <option value="<?= $row['id_poli'] ?>"
                                <?= old('id_poli', $dokter['id_poli']) == $row['id_poli'] ? 'selected' : '' ?>>
                                <?= esc($row['nama_poli']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki"
                            <?= old('jenis_kelamin', $dokter['jenis_kelamin']) == 'Laki-laki' ? 'selected' : '' ?>>
                            Laki-laki
                        </option>
                        <option value="Perempuan"
                            <?= old('jenis_kelamin', $dokter['jenis_kelamin']) == 'Perempuan' ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text"
                           name="no_hp"
                           class="form-control"
                           value="<?= old('no_hp', $dokter['no_hp']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif"
                            <?= old('status', $dokter['status']) == 'Aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>
                        <option value="Tidak Aktif"
                            <?= old('status', $dokter['status']) == 'Tidak Aktif' ? 'selected' : '' ?>>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>

                <a href="<?= site_url('dokter') ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
