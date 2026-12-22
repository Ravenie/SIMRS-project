
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$statistik = $statistik ?? [];

$totalPasien = (int) ($statistik['total_pasien'] ?? 0);
$totalSelesai = (int) ($statistik['selesai'] ?? 0);
$totalMenunggu = (int) ($statistik['menunggu'] ?? 0);
$totalDiproses = (int) ($statistik['diproses'] ?? 0);
$totalBatal = (int) ($statistik['batal'] ?? 0);

$formatTanggal = function ($tanggal) {
    return date('d-m-Y', strtotime($tanggal));
};

$labelHarian = array_map(
    fn($item) => date('d/m', strtotime($item['tanggal'])),
    $kunjunganHarian ?? []
);

$dataHarian = array_map(
    fn($item) => (int) $item['jumlah'],
    $kunjunganHarian ?? []
);

$labelPoli = array_column($kunjunganPoli ?? [], 'nama_poli');

$dataPoli = array_map(
    fn($item) => (int) $item['jumlah'],
    $kunjunganPoli ?? []
);
?>

<div class="container-fluid laporan-page">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Kunjungan Pasien</h3>
            <p class="text-muted mb-0">
                Ringkasan statistik dan analisis kunjungan pasien rumah sakit.
            </p>
        </div>

        <button onclick="window.print()" class="btn btn-success">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-funnel me-2"></i>Filter Laporan
            </h6>

            <form action="<?= site_url('laporan/kunjungan') ?>" method="get">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Tanggal Awal</label>
                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="<?= esc($tanggalAwal) ?>"
                               required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="<?= esc($tanggalAkhir) ?>"
                               required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Poli</label>
                        <select name="poli" class="form-select">
                            <option value="">Semua Poli</option>

                            <?php foreach ($daftarPoli as $poli): ?>
                                <option value="<?= esc($poli['nama_poli']) ?>"
                                    <?= $filterPoli === $poli['nama_poli'] ? 'selected' : '' ?>>
                                    <?= esc($poli['nama_poli']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Terapkan
                        </button>

                        <a href="<?= site_url('laporan/kunjungan') ?>"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- INFORMASI PERIODE -->
    <div class="mb-3 text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        Periode:
        <strong><?= $formatTanggal($tanggalAwal) ?></strong>
        sampai
        <strong><?= $formatTanggal($tanggalAkhir) ?></strong>

        <?php if ($filterPoli !== ''): ?>
            <span class="ms-2">
                | Poli: <strong><?= esc($filterPoli) ?></strong>
            </span>
        <?php endif; ?>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Kunjungan</p>
                            <h3 class="fw-bold mb-0 text-primary">
                                <?= number_format($jumlahKunjungan) ?>
                            </h3>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                    </div>
                    <small class="text-muted">Seluruh pendaftaran pada periode ini</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pasien Unik</p>
                            <h3 class="fw-bold mb-0 text-info">
                                <?= number_format($totalPasien) ?>
                            </h3>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <small class="text-muted">Jumlah pasien berbeda yang berkunjung</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Kunjungan Selesai</p>
                            <h3 class="fw-bold mb-0 text-success">
                                <?= number_format($totalSelesai) ?>
                            </h3>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <small class="text-muted">Pendaftaran dengan status selesai</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Belum Selesai</p>
                            <h3 class="fw-bold mb-0 text-warning">
                                <?= number_format($totalMenunggu + $totalDiproses) ?>
                            </h3>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                    <small class="text-muted">
                        <?= $totalMenunggu ?> menunggu dan <?= $totalDiproses ?> diproses
                    </small>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row g-3 mb-4">

        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Tren Kunjungan Harian</h5>
                    <p class="text-muted small mb-3">
                        Perkembangan jumlah kunjungan berdasarkan tanggal.
                    </p>

                    <?php if (!empty($kunjunganHarian)): ?>
                        <div class="chart-container">
                            <canvas id="grafikHarian"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-chart">
                            <i class="bi bi-bar-chart-line fs-2"></i>
                            <p class="mb-0 mt-2">Belum ada data kunjungan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Status Kunjungan</h5>
                    <p class="text-muted small mb-3">
                        Distribusi status seluruh pendaftaran.
                    </p>

                    <?php if ($jumlahKunjungan > 0): ?>
                        <div class="chart-container chart-doughnut">
                            <canvas id="grafikStatus"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-chart">
                            <i class="bi bi-pie-chart fs-2"></i>
                            <p class="mb-0 mt-2">Belum ada data.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Kunjungan Berdasarkan Poli</h5>
                    <p class="text-muted small mb-3">
                        Perbandingan jumlah pasien yang terdaftar pada setiap poli.
                    </p>

                    <?php if (!empty($kunjunganPoli)): ?>
                        <div class="chart-container chart-poli">
                            <canvas id="grafikPoli"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-chart">
                            <i class="bi bi-bar-chart fs-2"></i>
                            <p class="mb-0 mt-2">Belum ada data poli.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ANALISIS -->
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Analisis Kunjungan</h5>
        <p class="text-muted small mb-0">
            Informasi ringkas berdasarkan data yang telah difilter.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="insight-icon bg-primary-subtle text-primary">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div>
                        <small class="text-muted">Poli dengan Kunjungan Terbanyak</small>
                        <h5 class="fw-bold mb-0">
                            <?= esc($poliTeratas ?? '-') ?>
                        </h5>
                        <small class="text-muted">
                            <?= !empty($kunjunganPoli)
                                ? number_format((int) $kunjunganPoli[0]['jumlah']) . ' kunjungan'
                                : 'Belum tersedia data' ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="insight-icon bg-success-subtle text-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <small class="text-muted">Tanggal dengan Kunjungan Terbanyak</small>
                        <h5 class="fw-bold mb-0">
                            <?= esc($hariTerpadat ?? '-') ?>
                        </h5>
                        <small class="text-muted">
                            <?= (int) ($jumlahHariTerpadat ?? 0) ?> kunjungan
                        </small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL DETAIL -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Detail Data Kunjungan</h5>
            <small class="text-muted">
                Total <?= count($laporan) ?> data kunjungan ditemukan.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Pendaftaran</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Poli</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($laporan)): ?>

                            <?php foreach ($laporan as $index => $row): ?>
                                <?php
                                $status = $row['status_pendaftaran'];

                                $badge = match ($status) {
                                    'Menunggu' => 'bg-warning text-dark',
                                    'Diproses' => 'bg-info text-dark',
                                    'Selesai' => 'bg-success',
                                    'Batal' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= esc($row['no_pendaftaran']) ?></td>
                                    <td><?= esc($row['no_rm'] ?? '-') ?></td>
                                    <td><?= esc($row['nama_pasien']) ?></td>
                                    <td><?= esc($row['nama_poli'] ?? '-') ?></td>
                                    <td><?= $formatTanggal($row['tanggal_kunjungan']) ?></td>
                                    <td>
                                        <span class="badge <?= $badge ?>">
                                            <?= esc($status) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Tidak ada data kunjungan pada periode ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
.stat-card {
    transition: transform .2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-icon,
.insight-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 23px;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 300px;
}

.chart-doughnut {
    height: 280px;
}

.chart-poli {
    height: 320px;
}

.empty-chart {
    min-height: 230px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #89919a;
}

@media (max-width: 576px) {
    .chart-container {
        height: 250px;
    }

    .chart-poli {
        height: 300px;
    }
}

@media print {
    @page {
        size: landscape;
        margin: 12mm;
    }

    body {
        background: white !important;
        font-size: 10px;
    }

    .sidebar,
    .navbar,
    form,
    button,
    .btn {
        display: none !important;
    }

    .container-fluid {
        width: 100% !important;
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }

    .chart-container {
        height: 220px;
    }

    .table {
        font-size: 9px;
    }

    .laporan-page {
        padding: 0 !important;
    }
}
</style>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const labelHarian = <?= json_encode($labelHarian, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const dataHarian = <?= json_encode($dataHarian) ?>;

    const labelPoli = <?= json_encode($labelPoli, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const dataPoli = <?= json_encode($dataPoli) ?>;

    const dataStatus = [
        <?= $totalSelesai ?>,
        <?= $totalMenunggu ?>,
        <?= $totalDiproses ?>,
        <?= $totalBatal ?>
    ];

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false
    };

    // GRAFIK HARIAN
    const canvasHarian = document.getElementById('grafikHarian');

    if (canvasHarian) {
        new Chart(canvasHarian, {
            type: 'line',
            data: {
                labels: labelHarian,
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: dataHarian,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // GRAFIK STATUS
    const canvasStatus = document.getElementById('grafikStatus');

    if (canvasStatus) {
        new Chart(canvasStatus, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Menunggu', 'Diproses', 'Batal'],
                datasets: [{
                    data: dataStatus,
                    backgroundColor: [
                        '#198754',
                        '#ffc107',
                        '#0dcaf0',
                        '#dc3545'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                cutout: '65%'
            }
        });
    }

    // GRAFIK POLI
    const canvasPoli = document.getElementById('grafikPoli');

    if (canvasPoli) {
        new Chart(canvasPoli, {
            type: 'bar',
            data: {
                labels: labelPoli,
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: dataPoli,
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                    maxBarThickness: 55
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

});
</script>

<?= $this->endSection() ?>
