
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- PESAN SUKSES -->
<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('pesan')) ?>
    </div>
<?php endif; ?>

<!-- STATISTIK PASIEN -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <small class="text-muted">Total Pasien</small>
            <h2 class="fw-bold text-primary">
                <?= $totalPasien ?>
            </h2>
            <small>Seluruh data pasien</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <small class="text-muted">Pasien Laki-laki</small>
            <h2 class="fw-bold text-info">
                <?= $pasienLaki ?>
            </h2>
            <small>Jumlah pasien laki-laki</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <small class="text-muted">Pasien Perempuan</small>
            <h2 class="fw-bold text-danger">
                <?= $pasienPerempuan ?>
            </h2>
            <small>Jumlah pasien perempuan</small>
        </div>
    </div>

</div>

<!-- GRAFIK JENIS KELAMIN -->
<div class="card shadow-sm mt-4 mb-4">

    <div class="card-header bg-white p-3">
        <h5 class="mb-0">Grafik Jenis Kelamin Pasien</h5>
    </div>

    <div class="card-body">
        <div style="position: relative; width: 100%; height: 350px;">
            <canvas id="grafikPasien"></canvas>
        </div>
    </div>

</div>

<!-- DAFTAR PASIEN -->
<div class="card shadow-sm">

    <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pasien</h5>

        <a href="<?= site_url('pasien/tambah') ?>"
           class="btn btn-primary btn-sm">
            + Tambah Pasien
        </a>
    </div>

    <div class="card-body table-responsive">

        <!-- FORM PENCARIAN -->
        <form action="<?= site_url('pasien') ?>" method="get" class="mb-3">
            <div class="row g-2">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama pasien..."
                        value="<?= esc($_GET['keyword'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Semua Jenis Kelamin</option>

                        <option value="Laki-laki"
                            <?= (($_GET['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : '' ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            <?= (($_GET['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        Cari / Filter
                    </button>

                    <a href="<?= site_url('pasien') ?>" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        <!-- TABEL PASIEN -->
        <table class="table table-bordered table-hover align-middle">

            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>No. Rekam Medis</th>
                    <th>Nama Pasien</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($pasien as $p): ?>
                    <tr>
                        <td><?= esc($p['id_pasien']) ?></td>

                        <td>
                            <span class="badge bg-primary">
                                <?= esc($p['no_rm']) ?>
                            </span>
                        </td>

                        <td><?= esc($p['nama_pasien']) ?></td>
                        <td><?= esc($p['jenis_kelamin']) ?></td>
                        <td><?= esc($p['tanggal_lahir']) ?></td>
                        <td><?= esc($p['alamat']) ?></td>
                        <td><?= esc($p['no_hp']) ?></td>

                        <td>
                            <a href="<?= site_url('pasien/edit/' . $p['id_pasien']) ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="<?= site_url('pasien/detail/' . $p['id_pasien']) ?>"
                               class="btn btn-info btn-sm text-white">
                                Detail
                            </a>

                            <a href="<?= site_url('pasien/hapus/' . $p['id_pasien']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus pasien ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($pasien)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data pasien.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links() ?>
        </div>

    </div>
</div>

<!-- STYLE PAGINATION -->
<style>
    .pagination {
        gap: 8px;
    }

    .pagination .page-link {
        border-radius: 8px !important;
        padding: 8px 14px;
    }
</style>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('grafikPasien');

    new Chart(ctx, {
        type: 'doughnut',

        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [
                    <?= (int) $pasienLaki ?>,
                    <?= (int) $pasienPerempuan ?>
                ],
                backgroundColor: ['#36A2EB', '#FF6384'],
                borderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 14
                        },
                        padding: 20,
                        boxWidth: 15
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>
