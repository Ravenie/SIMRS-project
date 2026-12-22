
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Pemeriksaan Pasien</h3>
            <p class="text-muted mb-0">
                Form pencatatan hasil pemeriksaan pasien.
            </p>
        </div>

        <a href="<?= base_url('pemeriksaan') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Pesan Error -->
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Informasi Pasien -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-vcard me-2"></i>Informasi Pasien
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <small class="text-muted">Nomor Antrean</small>
                    <h6 class="fw-bold text-primary">
                        <?= esc($antrean['nomor_antrean']) ?>
                    </h6>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Nomor Rekam Medis</small>
                    <h6 class="fw-bold">
                        <?= esc($antrean['no_rm']) ?>
                    </h6>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Nama Pasien</small>
                    <h6 class="fw-bold">
                        <?= esc($antrean['nama_pasien']) ?>
                    </h6>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Jenis Kelamin</small>
                    <h6 class="fw-bold">
                        <?= esc($antrean['jenis_kelamin'] ?? '-') ?>
                    </h6>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Tanggal Lahir</small>
                    <h6 class="fw-bold">
                        <?= !empty($antrean['tanggal_lahir'])
                            ? date('d-m-Y', strtotime($antrean['tanggal_lahir']))
                            : '-' ?>
                    </h6>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Poli Tujuan</small>
                    <h6 class="fw-bold">
                        <?= esc($antrean['jenis_layanan']) ?>
                    </h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pemeriksaan -->
    <form action="<?= base_url('pemeriksaan/simpan') ?>" method="post">
        <?= csrf_field() ?>

        <input type="hidden" name="id_antrean"
            value="<?= esc($antrean['id_antrean']) ?>">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clipboard2-pulse me-2"></i>Hasil Pemeriksaan
                </h5>
            </div>

            <div class="card-body">

                <!-- Dokter -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Dokter Pemeriksa <span class="text-danger">*</span>
                    </label>

                    <select name="id_dokter" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>

                        <?php foreach ($dokter as $d) : ?>
                            <option value="<?= esc($d['id_dokter']) ?>"
                                <?= old('id_dokter') == $d['id_dokter'] ? 'selected' : '' ?>>
                                <?= esc($d['nama_dokter']) ?>
                                (<?= esc($d['nama_poli']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if (empty($dokter)) : ?>
                        <small class="text-danger">
                            Belum ada dokter aktif untuk poli ini. Periksa data dokter dan poli.
                        </small>
                    <?php endif; ?>
                </div>

                <hr>

                <!-- Keluhan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Keluhan Pasien <span class="text-danger">*</span>
                    </label>

                    <textarea name="keluhan" class="form-control" rows="3"
                        placeholder="Masukkan keluhan pasien..."
                        required><?= esc(old('keluhan')) ?></textarea>
                </div>

                <!-- Tanda Vital -->
                <h6 class="fw-bold mt-4 mb-3">Tanda-Tanda Vital</h6>

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Tekanan Darah</label>
                        <div class="input-group">
                            <input type="text" name="tekanan_darah"
                                class="form-control"
                                placeholder="120/80"
                                value="<?= esc(old('tekanan_darah')) ?>">
                            <span class="input-group-text">mmHg</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Suhu Tubuh</label>
                        <div class="input-group">
                            <input type="number" step="0.1" name="suhu"
                                class="form-control"
                                placeholder="36.5"
                                value="<?= esc(old('suhu')) ?>">
                            <span class="input-group-text">°C</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Berat Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="berat_badan"
                                class="form-control"
                                placeholder="60"
                                value="<?= esc(old('berat_badan')) ?>">
                            <span class="input-group-text">kg</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tinggi Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="tinggi_badan"
                                class="form-control"
                                placeholder="165"
                                value="<?= esc(old('tinggi_badan')) ?>">
                            <span class="input-group-text">cm</span>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <!-- Diagnosis -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Diagnosis <span class="text-danger">*</span>
                    </label>

                    <textarea name="diagnosis" class="form-control" rows="3"
                        placeholder="Masukkan diagnosis..."
                        required><?= esc(old('diagnosis')) ?></textarea>
                </div>

                <!-- Tindakan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tindakan Medis</label>

                    <textarea name="tindakan" class="form-control" rows="3"
                        placeholder="Masukkan tindakan medis..."><?= esc(old('tindakan')) ?></textarea>
                </div>

                <!-- Catatan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Tambahan</label>

                    <textarea name="catatan" class="form-control" rows="3"
                        placeholder="Catatan tambahan jika diperlukan..."><?= esc(old('catatan')) ?></textarea>
                </div>

            </div>

            <div class="card-footer bg-white py-3 text-end">
                <a href="<?= base_url('pemeriksaan') ?>"
                    class="btn btn-light border me-2">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary"
                    <?= empty($dokter) ? 'disabled' : '' ?>>
                    <i class="bi bi-save me-1"></i> Simpan Pemeriksaan
                </button>
            </div>

        </div>
    </form>

</div>

<?= $this->endSection() ?>
