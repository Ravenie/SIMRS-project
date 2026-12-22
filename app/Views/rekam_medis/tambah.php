
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Rekam Medis</h3>
        <p class="text-muted mb-0">
            Catat hasil pemeriksaan pasien.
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

    <form action="<?= site_url('rekam-medis/simpan') ?>" method="post">

        <?= csrf_field() ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-person-vcard me-2"></i>
                Identitas Pemeriksaan
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pasien</label>

                        <select name="id_pasien" class="form-select" required>
                            <option value="">-- Pilih Pasien --</option>

                            <?php foreach ($pasien as $row): ?>
                                <option value="<?= $row['id_pasien'] ?>"
                                    <?= old('id_pasien') == $row['id_pasien'] ? 'selected' : '' ?>>
                                    <?= esc($row['no_rm']) ?> -
                                    <?= esc($row['nama_pasien']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dokter Pemeriksa</label>

                        <select name="id_dokter" class="form-select" required>
                            <option value="">-- Pilih Dokter --</option>

                            <?php foreach ($dokter as $row): ?>
                                <option value="<?= $row['id_dokter'] ?>"
                                    <?= old('id_dokter') == $row['id_dokter'] ? 'selected' : '' ?>>
                                    <?= esc($row['nama_dokter']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-heart-pulse me-2"></i>
                Hasil Pemeriksaan
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Keluhan Pasien</label>
                    <textarea name="keluhan"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan keluhan pasien..."
                              required><?= old('keluhan') ?></textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tekanan Darah</label>
                        <input type="text"
                               name="tekanan_darah"
                               class="form-control"
                               value="<?= old('tekanan_darah') ?>"
                               placeholder="Contoh: 120/80">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Suhu Tubuh (°C)</label>
                        <input type="number"
                               name="suhu"
                               class="form-control"
                               step="0.1"
                               min="0"
                               value="<?= old('suhu') ?>"
                               placeholder="Contoh: 36.5">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number"
                               name="berat_badan"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="<?= old('berat_badan') ?>"
                               placeholder="Contoh: 60">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number"
                               name="tinggi_badan"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="<?= old('tinggi_badan') ?>"
                               placeholder="Contoh: 165">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan diagnosis pemeriksaan..."
                              required><?= old('diagnosis') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tindakan Medis</label>
                    <textarea name="tindakan"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan tindakan medis..."><?= old('tindakan') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Catatan tambahan..."><?= old('catatan') ?></textarea>
                </div>

            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Rekam Medis
            </button>

            <a href="<?= site_url('rekam-medis') ?>" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

<?= $this->endSection() ?>
