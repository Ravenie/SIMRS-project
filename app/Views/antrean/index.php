
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Antrean Pasien</h4>
        <p class="text-muted mb-0">
            Daftar antrean kunjungan pasien rumah sakit
        </p>
    </div>
</div>

<!-- PESAN -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<!-- TABEL ANTREAN -->
<div class="card shadow-sm">

    <div class="card-header bg-white p-3">
        <h5 class="mb-0">Daftar Antrean</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Nomor Antrean</th>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Layanan</th>
                        <th>Tanggal Antrean</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($antrean)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($antrean as $a): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <span class="badge bg-primary fs-6">
                                        <?= esc($a['nomor_antrean']) ?>
                                    </span>
                                </td>

                                <td><?= esc($a['no_rm']) ?></td>

                                <td><?= esc($a['nama_pasien']) ?></td>

                                <td><?= esc($a['jenis_layanan']) ?></td>

                                <td><?= esc($a['tanggal_antrean']) ?></td>

                                <!-- STATUS DAN AKSI -->
                                <td>
                                    <div class="d-flex flex-column gap-2">

                                        <form
                                            action="<?= site_url('antrean/update-status/' . $a['id_antrean']) ?>"
                                            method="post"
                                            class="d-flex gap-2">

                                            <?= csrf_field() ?>

                                            <select
                                                name="status_antrean"
                                                class="form-select form-select-sm">

                                                <option value="Menunggu"
                                                    <?= $a['status_antrean'] == 'Menunggu' ? 'selected' : '' ?>>
                                                    Menunggu
                                                </option>

                                                <option value="Dipanggil"
                                                    <?= $a['status_antrean'] == 'Dipanggil' ? 'selected' : '' ?>>
                                                    Dipanggil
                                                </option>

                                                <option value="Selesai"
                                                    <?= $a['status_antrean'] == 'Selesai' ? 'selected' : '' ?>>
                                                    Selesai
                                                </option>

                                                <option value="Batal"
                                                    <?= $a['status_antrean'] == 'Batal' ? 'selected' : '' ?>>
                                                    Batal
                                                </option>

                                            </select>

                                            <button type="submit"
                                                    class="btn btn-sm btn-primary">
                                                Simpan
                                            </button>

                                        </form>

                                        <!-- TOMBOL HAPUS -->
                                        <?php if ($a['status_antrean'] == 'Selesai'): ?>

                                            <form
                                                action="<?= site_url('antrean/hapus/' . $a['id_antrean']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Yakin ingin menghapus antrean ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Belum ada antrean pasien.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
