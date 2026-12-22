
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HEADER PENDAFTARAN -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Pendaftaran</h4>
        <p class="text-muted mb-0">
            Daftar kunjungan pasien rumah sakit
        </p>
    </div>

    <a href="<?= site_url('pendaftaran/tambah') ?>"
       class="btn btn-primary">
        + Pendaftaran Baru
    </a>
</div>

<!-- PESAN SUKSES -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<!-- TABEL PENDAFTARAN -->
<div class="card shadow-sm">

    <div class="card-header bg-white p-3">
        <h5 class="mb-0">Daftar Kunjungan Pasien</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>No. Pendaftaran</th>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Jenis Layanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($pendaftaran)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pendaftaran as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?= esc($p['no_pendaftaran']) ?>
                                    </span>
                                </td>

                                <td><?= esc($p['no_rm']) ?></td>

                                <td><?= esc($p['nama_pasien']) ?></td>

                                <td><?= esc($p['tanggal_kunjungan']) ?></td>

                                <td><?= esc($p['jenis_layanan']) ?></td>

                                <td>
                                    <form
                                        action="<?= site_url('pendaftaran/update-status/' . $p['id_pendaftaran']) ?>"
                                        method="post"
                                        class="d-flex gap-2">

                                        <?= csrf_field() ?>

                                        <select
                                            name="status_pendaftaran"
                                            class="form-select form-select-sm">

                                            <option value="Menunggu"
                                                <?= $p['status_pendaftaran'] == 'Menunggu' ? 'selected' : '' ?>>
                                                Menunggu
                                            </option>

                                            <option value="Diproses"
                                                <?= $p['status_pendaftaran'] == 'Diproses' ? 'selected' : '' ?>>
                                                Diproses
                                            </option>

                                            <option value="Selesai"
                                                <?= $p['status_pendaftaran'] == 'Selesai' ? 'selected' : '' ?>>
                                                Selesai
                                            </option>

                                            <option value="Batal"
                                                <?= $p['status_pendaftaran'] == 'Batal' ? 'selected' : '' ?>>
                                                Batal
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-sm btn-primary">
                                            Simpan
                                        </button>

                                    </form>
                                </td>

                                
<td>
    <?php if ($p['status_pendaftaran'] == 'Selesai'): ?>

        <a href="<?= site_url('antrean/buat/' . $p['id_pendaftaran']) ?>"
           class="btn btn-sm btn-success">
            <i class="bi bi-ticket-perforated"></i>
            Buat Antrean
        </a>

    <?php elseif ($p['status_pendaftaran'] == 'Batal'): ?>

        <span class="badge bg-danger">Dibatalkan</span>

    <?php else: ?>

        <span class="badge bg-secondary">
            Selesaikan Pendaftaran
        </span>

    <?php endif; ?>
</td>

                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">
                                Belum ada data pendaftaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
