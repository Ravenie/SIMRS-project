
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Jadwal Dokter</h3>
        <p class="text-muted mb-0">
            Masukkan informasi jadwal praktik dokter.
        </p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= site_url('jadwal-dokter/simpan') ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Nama Dokter <span class="text-danger">*</span>
                        </label>

                        <select name="id_dokter" class="form-select" required>
                            <option value="">-- Pilih Dokter --</option>

                            <?php foreach ($dokter as $d): ?>
                                <option value="<?= $d['id_dokter'] ?>"
                                    <?= old('id_dokter') == $d['id_dokter'] ? 'selected' : '' ?>>
                                    <?= esc($d['nama_dokter']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Hari Praktik <span class="text-danger">*</span>
                        </label>

                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>

                            <?php
                            $hari = [
                                'Senin', 'Selasa', 'Rabu',
                                'Kamis', 'Jumat', 'Sabtu', 'Minggu'
                            ];
                            ?>

                            <?php foreach ($hari as $h): ?>
                                <option value="<?= $h ?>"
                                    <?= old('hari') == $h ? 'selected' : '' ?>>
                                    <?= $h ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jam Mulai <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="jam_mulai"
                               class="form-control"
                               value="<?= old('jam_mulai') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jam Selesai <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="jam_selesai"
                               class="form-control"
                               value="<?= old('jam_selesai') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Status Jadwal
                        </label>

                        <select name="status" class="form-select">
                            <option value="Aktif">Aktif</option>
                            <option value="Libur">Libur</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <input type="text"
                               name="keterangan"
                               class="form-control"
                               placeholder="Contoh: Praktik pagi">
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?= site_url('jadwal-dokter') ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Jadwal
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
