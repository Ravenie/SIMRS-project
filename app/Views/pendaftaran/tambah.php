
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-4">
    <h4 class="fw-bold">Pendaftaran Pasien</h4>
    <p class="text-muted mb-0">
        Formulir pendaftaran kunjungan pasien
    </p>
</div>

<!-- PESAN ERROR -->
<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- FORM PENDAFTARAN -->
<div class="card shadow-sm">

    <div class="card-header bg-white p-3">
        <h5 class="mb-0">Formulir Pendaftaran</h5>
    </div>

    <div class="card-body p-4">

        <form action="<?= site_url('pendaftaran/simpan') ?>" method="post">

            <?= csrf_field() ?>

            <!-- PILIH PASIEN -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Pilih Pasien
                </label>

                <select name="id_pasien" class="form-select" required>
                    <option value="">-- Pilih Pasien --</option>

                    <?php foreach ($pasien as $p): ?>
                        <option value="<?= esc($p['id_pasien']) ?>"
                            <?= old('id_pasien') == $p['id_pasien'] ? 'selected' : '' ?>>
                            <?= esc($p['no_rm']) ?> - <?= esc($p['nama_pasien']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- TANGGAL KUNJUNGAN -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Tanggal Kunjungan
                </label>

                <input
                    type="date"
                    name="tanggal_kunjungan"
                    class="form-control"
                    value="<?= old('tanggal_kunjungan') ?>"
                    required>
            </div>

            <!-- JENIS LAYANAN -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Jenis Layanan
                </label>

                <select name="jenis_layanan" class="form-select" required>
                    <option value="">-- Pilih Layanan --</option>

                    <option value="Poli Umum"
                        <?= old('jenis_layanan') == 'Poli Umum' ? 'selected' : '' ?>>
                        Poli Umum
                    </option>

                    <option value="Poli Gigi"
                        <?= old('jenis_layanan') == 'Poli Gigi' ? 'selected' : '' ?>>
                        Poli Gigi
                    </option>

                    <option value="Poli Anak"
                        <?= old('jenis_layanan') == 'Poli Anak' ? 'selected' : '' ?>>
                        Poli Anak
                    </option>

                    <option value="Poli Penyakit Dalam"
                        <?= old('jenis_layanan') == 'Poli Penyakit Dalam' ? 'selected' : '' ?>>
                        Poli Penyakit Dalam
                    </option>

                    <option value="IGD"
                        <?= old('jenis_layanan') == 'IGD' ? 'selected' : '' ?>>
                        IGD (Simulasi)
                    </option>

                </select>
            </div>

            <!-- TOMBOL -->
            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('pendaftaran') ?>"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Pendaftaran
                </button>

            </div>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
