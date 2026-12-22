
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER DASHBOARD -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard SIMRS</h4>
        <p class="text-muted mb-0">
            Selamat datang, <?= esc(session()->get('nama')) ?>.
            Berikut ringkasan informasi sistem rumah sakit.
        </p>
    </div>

    <!-- TANGGAL -->
    <div class="mb-4">
        <span class="text-muted">
            <i class="bi bi-calendar3"></i>
            <?= date('d-m-Y') ?>
        </span>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pasien</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($totalPasien) ?>
                            </h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded p-3">
                            <i class="bi bi-people fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pendaftaran Hari Ini</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($pendaftaranHariIni) ?>
                            </h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded p-3">
                            <i class="bi bi-clipboard-check fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Antrean Menunggu</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($antreanMenunggu) ?>
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded p-3">
                            <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Antrean Dipanggil</p>
                            <h3 class="fw-bold mb-0">
                                <?= number_format($antreanDipanggil) ?>
                            </h3>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded p-3">
                            <i class="bi bi-megaphone fs-3 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK KUNJUNGAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-bar-chart-line text-primary"></i>
                    Grafik Kunjungan Pasien
                </h5>
                <p class="text-muted small mb-0">
                    Jumlah pendaftaran pasien selama 7 hari terakhir.
                </p>
            </div>

            <div style="position: relative; height: 320px;">
                <canvas id="grafikKunjungan"></canvas>
            </div>

        </div>
    </div>

    <!-- PUSAT AKTIVITAS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-activity text-primary"></i>
                        Pusat Aktivitas SIMRS
                    </h5>
                    <p class="text-muted small mb-0">
                        Riwayat aktivitas terbaru pengguna sistem.
                    </p>
                </div>

                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <?= number_format($aktivitasHariIni) ?> aktivitas hari ini
                </span>
            </div>

            <?php if (!empty($aktivitasTerbaru)): ?>

                <div class="activity-timeline">

                    <?php foreach ($aktivitasTerbaru as $aktivitas): ?>

                        <?php
                            $ikon = 'bi-activity';
                            $warna = 'secondary';

                            if (stripos($aktivitas['aktivitas'], 'Pendaftaran') !== false) {
                                $ikon = 'bi-clipboard-check';
                                $warna = 'success';
                            } elseif (stripos($aktivitas['aktivitas'], 'Pemeriksaan') !== false) {
                                $ikon = 'bi-heart-pulse';
                                $warna = 'primary';
                            } elseif (stripos($aktivitas['aktivitas'], 'Antrean') !== false) {
                                $ikon = 'bi-people';
                                $warna = 'warning';
                            } elseif (stripos($aktivitas['aktivitas'], 'Login') !== false) {
                                $ikon = 'bi-box-arrow-in-right';
                                $warna = 'info';
                            }
                        ?>

                        <div class="activity-item">
                            <div class="activity-icon bg-<?= $warna ?> bg-opacity-10 text-<?= $warna ?>">
                                <i class="bi <?= $ikon ?>"></i>
                            </div>

                            <div class="activity-content">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            <?= esc($aktivitas['aktivitas']) ?>
                                        </h6>

                                        <p class="text-muted small mb-2">
                                            <?= esc($aktivitas['keterangan'] ?? '-') ?>
                                        </p>
                                    </div>

                                    <span class="badge bg-light text-dark border">
                                        <?= date('d/m/Y H:i', strtotime($aktivitas['created_at'])) ?>
                                    </span>
                                </div>

                                <div class="small text-muted">
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?= esc($aktivitas['nama_pengguna']) ?>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <h6 class="fw-bold mt-3">Belum Ada Aktivitas</h6>
                    <p class="text-muted small mb-0">
                        Aktivitas pengguna akan muncul di sini.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <!-- INFORMASI SISTEM -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle text-primary"></i>
                Informasi Sistem
            </h5>

            <p class="text-muted mb-0">
                Sistem Informasi Manajemen Rumah Sakit (SIMRS) ini
                digunakan untuk mengelola data pasien, pendaftaran,
                antrean, pemeriksaan, rekam medis, dan pengguna sistem
                secara terintegrasi.
            </p>
        </div>
    </div>

</div>

<style>
    .activity-timeline {
        position: relative;
    }

    .activity-item {
        display: flex;
        gap: 16px;
        position: relative;
        padding-bottom: 24px;
    }

    .activity-item:not(:last-child)::before {
        content: "";
        position: absolute;
        left: 20px;
        top: 43px;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }

    .activity-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        position: relative;
        z-index: 1;
    }

    .activity-content {
        flex: 1;
        min-width: 0;
        padding: 3px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .activity-item:last-child {
        padding-bottom: 0;
    }

    .activity-item:last-child .activity-content {
        border-bottom: none;
    }

    @media (max-width: 576px) {
        .activity-item {
            gap: 10px;
        }

        .activity-content .badge {
            font-size: 10px;
        }
    }
</style>

<!-- LIBRARY CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labelGrafik = <?= json_encode($labelGrafik) ?>;
    const dataGrafik = <?= json_encode($dataGrafik) ?>;

    const ctx = document.getElementById('grafikKunjungan');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: labelGrafik,

            datasets: [{
                label: 'Jumlah Pendaftaran',
                data: dataGrafik,
                backgroundColor: 'rgba(54, 115, 210, 0.75)',
                borderColor: 'rgb(54, 115, 210)',
                borderWidth: 1,
                borderRadius: 6,
                maxBarThickness: 55
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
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
                        text: 'Jumlah Pendaftaran'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>
