<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Rekam Medis</h3>
        <p class="text-muted mb-0">Perbarui hasil pemeriksaan pasien.</p>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= site_url('rekam-medis/update/' . $rekamMedis['id_rekam_medis']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <h5 class="fw-bold mb-3">Informasi Pasien</h5>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Rekam Medis</label>
                        <input type="text" class="form-control"
                               value="<?= esc($rekamMedis['no_rm']) ?>" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" class="form-control"
                               value="<?= esc($rekamMedis['nama_pasien']) ?>" readonly>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Data Pemeriksaan</h5>

                <div class="mb-3">
                    <label class="form-label">Dokter Pemeriksa</label>
                    <select name="id_dokter" class="form-select" required>
                        <option value="">Pilih Dokter</option>

                        <?php foreach ($dokter as $d): ?>
                            <option value="<?= $d['id_dokter'] ?>"
                                <?= $d['id_dokter'] == $rekamMedis['id_dokter'] ? 'selected' : '' ?>>
                                <?= esc($d['nama_dokter']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keluhan</label>
                    <textarea name="keluhan" class="form-control" rows="3" required><?= esc($rekamMedis['keluhan']) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tekanan Darah</label>
                        <input type="text" name="tekanan_darah"
                               class="form-control"
                               value="<?= esc($rekamMedis['tekanan_darah'] ?? '') ?>"
                               placeholder="Contoh: 120/80">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Suhu Tubuh (°C)</label>
                        <input type="number" step="0.1" name="suhu"
                               class="form-control"
                               value="<?= esc($rekamMedis['suhu'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="berat_badan"
                               class="form-control"
                               value="<?= esc($rekamMedis['berat_badan'] ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" name="tinggi_badan"
                               class="form-control"
                               value="<?= esc($rekamMedis['tinggi_badan'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" class="form-control" rows="3" required><?= esc($rekamMedis['diagnosis']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tindakan</label>
                    <textarea name="tindakan" class="form-control" rows="3"><?= esc($rekamMedis['tindakan'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="catatan" class="form-control" rows="3"><?= esc($rekamMedis['catatan'] ?? '') ?></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= site_url('rekam-medis') ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>