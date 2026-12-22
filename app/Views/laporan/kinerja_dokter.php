
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $tanggalAwal = $tanggalAwal ?? date('Y-m-01');
    $tanggalAkhir = $tanggalAkhir ?? date('Y-m-d');
    $filterPoli = $filterPoli ?? '';
    $daftarPoli = $daftarPoli ?? [];
    $statistik = $statistik ?? [];
    $kinerjaDokter = $kinerjaDokter ?? [];
    $detailPemeriksaan = $detailPemeriksaan ?? [];

    $dokterTeratas = $dokterTeratas ?? '-';
    $jumlahPemeriksaanTeratas = $jumlahPemeriksaanTeratas ?? 0;

    $totalPemeriksaan = (int) ($statistik['total_pemeriksaan'] ?? 0);
    $totalDokter = (int) ($statistik['total_dokter'] ?? 0);
    $totalPasien = (int) ($statistik['total_pasien'] ?? 0);
    $totalPoli = (int) ($statistik['total_poli'] ?? 0);
?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Kinerja Dokter</h3>
            <p class="text-muted mb-0">
                Ringkasan aktivitas pemeriksaan dan produktivitas dokter.
            </p>
        </div>

        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-4 no-print">
        <div class="card-body">
            <form method="get" action="<?= site_url('laporan/kinerja-dokter') ?>">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Awal</label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            class="form-control"
                            value="<?= esc($tanggalAwal) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="<?= esc($tanggalAkhir) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Poli</label>
                        <select name="poli" class="form-select">
                            <option value="">Semua Poli</option>

                            <?php foreach ($daftarPoli as $poli): ?>
                                <option
                                    value="<?= esc($poli['nama_poli']) ?>"
                                    <?= $filterPoli === $poli['nama_poli'] ? 'selected' : '' ?>
                                >
                                    <?= esc($poli['nama_poli']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>

                        <a href="<?= site_url('laporan/kinerja-dokter') ?>"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- INFORMASI PERIODE -->
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            Periode:
            <strong><?= date('d-m-Y', strtotime($tanggalAwal)) ?></strong>
            sampai
            <strong><?= date('d-m-Y', strtotime($tanggalAkhir)) ?></strong>
        </div>

        <?php if ($filterPoli !== ''): ?>
            <div class="text-muted small">
                Poli: <strong><?= esc($filterPoli) ?></strong>
            </div>
        <?php else: ?>
            <div class="text-muted small">
                Poli: <strong>Semua Poli</strong>
            </div>
        <?php endif; ?>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pemeriksaan</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalPemeriksaan) ?>
                            </h3>
                        </div>
                        <div class="rounded-3 bg-primary bg-opacity-10 p-3 text-primary">
                            <i class="bi bi-clipboard2-pulse fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Dokter Memeriksa</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalDokter) ?>
                            </h3>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 p-3 text-success">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pasien Diperiksa</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalPasien) ?>
                            </h3>
                        </div>
                        <div class="rounded-3 bg-info bg-opacity-10 p-3 text-info">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Poli Terlayani</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalPoli) ?>
                            </h3>
                        </div>
                        <div class="rounded-3 bg-warning bg-opacity-10 p-3 text-warning">
                            <i class="bi bi-hospital fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- INSIGHT DOKTER TERATAS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                    <i class="bi bi-trophy fs-4"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Dokter dengan Pemeriksaan Terbanyak
                    </h6>

                    <?php if ($dokterTeratas !== '-' && $jumlahPemeriksaanTeratas > 0): ?>
                        <p class="mb-0">
                            <strong><?= esc($dokterTeratas) ?></strong>
                            mencatat
                            <strong><?= number_format($jumlahPemeriksaanTeratas) ?></strong>
                            pemeriksaan pada periode yang dipilih.
                        </p>
                    <?php else: ?>
                        <p class="text-muted mb-0">
                            Belum terdapat data pemeriksaan pada periode ini.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Grafik Pemeriksaan per Dokter</h5>
            <small class="text-muted">
                Perbandingan jumlah pemeriksaan berdasarkan dokter.
            </small>
        </div>

        <div class="card-body">
            <?php if (!empty($kinerjaDokter)): ?>
                <div class="chart-container">
                    <canvas id="grafikDokter"></canvas>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bar-chart fs-1"></i>
                    <p class="mt-2 mb-0">
                        Belum ada data pemeriksaan untuk ditampilkan.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- TABEL KINERJA DOKTER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Rincian Kinerja Dokter</h5>
            <small class="text-muted">
                Rekapitulasi pemeriksaan setiap dokter.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Dokter</th>
                            <th>Poli</th>
                            <th>Total Pemeriksaan</th>
                            <th>Pasien Diperiksa</th>
                            <th>Pemeriksaan Terakhir</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($kinerjaDokter)): ?>
                            <?php foreach ($kinerjaDokter as $index => $dokter): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($dokter['nama_dokter']) ?>
                                    </td>

                                    <td>
                                        <?= esc($dokter['nama_poli']) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= number_format((int) $dokter['total_pemeriksaan']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= number_format((int) $dokter['total_pasien']) ?>
                                    </td>

                                    <td>
                                        <?= !empty($dokter['pemeriksaan_terakhir'])
                                            ? date('d-m-Y H:i', strtotime($dokter['pemeriksaan_terakhir']))
                                            : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada data kinerja dokter.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                    <?php if (!empty($kinerjaDokter)): ?>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Pemeriksaan</th>
                                <th colspan="3">
                                    <?= number_format($totalPemeriksaan) ?>
                                </th>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <!-- DETAIL RIWAYAT PEMERIKSAAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Detail Riwayat Pemeriksaan</h5>
            <small class="text-muted">
                Daftar pemeriksaan pasien berdasarkan periode laporan.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Diagnosis</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($detailPemeriksaan)): ?>
                            <?php foreach ($detailPemeriksaan as $index => $detail): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= date('d-m-Y H:i', strtotime($detail['tanggal_pemeriksaan'])) ?>
                                    </td>

                                    <td>
                                        <?= esc($detail['no_rm']) ?>
                                    </td>

                                    <td>
                                        <?= esc($detail['nama_pasien']) ?>
                                    </td>

                                    <td>
                                        <?= esc($detail['nama_dokter']) ?>
                                    </td>

                                    <td>
                                        <?= esc($detail['nama_poli']) ?>
                                    </td>

                                    <td>
                                        <?= esc($detail['diagnosis']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada riwayat pemeriksaan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikDokter');

    if (!canvas) {
        return;
    }

    const labels = <?= json_encode(
        array_column($kinerjaDokter, 'nama_dokter'),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    const values = <?= json_encode(
        array_map('intval', array_column($kinerjaDokter, 'total_pemeriksaan'))
    ) ?>;

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Jumlah Pemeriksaan',
                data: values,
                backgroundColor: 'rgba(23, 54, 93, 0.75)',
                borderColor: '#17365d',
                borderWidth: 1,
                borderRadius: 6,
                maxBarThickness: 65
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.parsed.y + ' pemeriksaan';
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Pemeriksaan'
                    }
                },

                x: {
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            }
        }
    });

});
</script>

<style>
.chart-container {
    position: relative;
    width: 100%;
    height: 350px;
}

@media (max-width: 768px) {
    .chart-container {
        height: 300px;
    }
}

@media print {
    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    body {
        background: white !important;
        font-size: 10px;
    }

    .sidebar,
    .topbar,
    .no-print,
    button,
    .btn,
    form {
        display: none !important;
    }

    .main-content {
        padding: 0 !important;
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

    .card-header {
        background: white !important;
    }

    .table {
        font-size: 9px;
    }

    .chart-container {
        height: 250px;
    }
}
</style>

<?= $this->endSection() ?>
