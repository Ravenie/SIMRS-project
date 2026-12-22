
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIMRS') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .sidebar {
            width: 240px;
            min-width: 240px;
            background: #17365d;
            color: white;
            padding: 25px 18px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .sidebar.closed {
            width: 0;
            min-width: 0;
            padding-left: 0;
            padding-right: 0;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 7px;
            white-space: nowrap;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #294d75;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .topbar {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .menu-toggle {
            background: #17365d;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 9px 14px;
            font-size: 20px;
            cursor: pointer;
        }

        .menu-toggle:hover {
            background: #294d75;
        }

        .card {
            border: none;
            border-radius: 10px;
        }

        .table th {
            white-space: nowrap;
        }

        .user-info {
            text-align: right;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                min-width: 200px;
                padding: 20px 12px;
            }

            .sidebar.closed {
                width: 0;
                min-width: 0;
                padding-left: 0;
                padding-right: 0;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar" id="sidebar">

        <h4 class="mb-4">SIMRS</h4>
        <hr>

        <p class="small fw-bold text-uppercase">Menu Utama</p>

        <!-- DASHBOARD -->
        <a href="<?= site_url('/') ?>"
           class="<?= ($activeMenu ?? '') == 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <!-- DATA PASIEN -->
        <a href="<?= site_url('pasien') ?>"
           class="<?= ($activeMenu ?? '') == 'pasien' ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            Data Pasien
        </a>

        <!-- PENDAFTARAN -->
        <?php if (in_array(session()->get('role'), ['Admin', 'Petugas Pendaftaran'])): ?>
            <a href="<?= site_url('pendaftaran') ?>"
               class="<?= ($activeMenu ?? '') == 'pendaftaran' ? 'active' : '' ?>">
                <i class="bi bi-clipboard-check"></i>
                Pendaftaran
            </a>
        <?php endif; ?>

        <!-- ANTREAN -->
        <a href="<?= site_url('antrean') ?>"
           class="<?= ($activeMenu ?? '') == 'antrean' ? 'active' : '' ?>">
            <i class="bi bi-ticket-perforated"></i>
            Antrean Pasien
        </a>

        <!-- LAPORAN -->
        <?php if (in_array(session()->get('role'), ['Admin', 'Petugas Pendaftaran'])): ?>

            <!-- LAPORAN KUNJUNGAN -->
            <a href="<?= site_url('laporan/kunjungan') ?>"
               class="<?= ($activeMenu ?? '') == 'laporan' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Laporan Kunjungan
            </a>

            <!-- LAPORAN KINERJA DOKTER -->
            <a href="<?= site_url('laporan/kinerja-dokter') ?>"
               class="<?= ($activeMenu ?? '') == 'laporan_dokter' ? 'active' : '' ?>">
                <i class="bi bi-person-lines-fill"></i>
                Laporan Kinerja Dokter
            </a>

        <?php endif; ?>

        <!-- PEMERIKSAAN -->
        <?php if (in_array(session()->get('role'), ['Admin', 'Petugas Poli'])): ?>
            <a href="<?= site_url('pemeriksaan') ?>"
               class="<?= ($activeMenu ?? '') == 'pemeriksaan' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-pulse"></i>
                Pemeriksaan
            </a>
        <?php endif; ?>

        <!-- REKAM MEDIS -->
        <?php if (in_array(session()->get('role'), ['Admin', 'Petugas Poli'])): ?>
            <a href="<?= site_url('rekam-medis') ?>"
               class="<?= ($activeMenu ?? '') == 'rekam_medis' ? 'active' : '' ?>">
                <i class="bi bi-journal-medical"></i>
                Rekam Medis
            </a>
        <?php endif; ?>

        <!-- ADMINISTRASI -->
        <?php if (session()->get('role') === 'Admin'): ?>
            <hr>

            <p class="small fw-bold text-uppercase">Administrasi</p>

            <!-- MASTER POLI -->
            <a href="<?= site_url('poli') ?>"
               class="<?= ($activeMenu ?? '') == 'poli' ? 'active' : '' ?>">
                <i class="bi bi-hospital"></i>
                Master Poli
            </a>

            <!-- MASTER DOKTER -->
            <a href="<?= site_url('dokter') ?>"
               class="<?= ($activeMenu ?? '') == 'dokter' ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i>
                Master Dokter
            </a>

            <!-- JADWAL DOKTER -->
            <a href="<?= site_url('jadwal-dokter') ?>"
               class="<?= ($activeMenu ?? '') == 'jadwal_dokter' ? 'active' : '' ?>">
                <i class="bi bi-calendar-week"></i>
                Jadwal Dokter
            </a>

            <!-- KELOLA PENGGUNA -->
            <a href="<?= site_url('pengguna') ?>"
               class="<?= ($activeMenu ?? '') == 'pengguna' ? 'active' : '' ?>">
                <i class="bi bi-person-gear"></i>
                Kelola Pengguna
            </a>

        <?php endif; ?>

        <hr>

        <!-- LOGOUT -->
        <a href="<?= site_url('logout') ?>"
           onclick="return confirm('Apakah kamu yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </aside>

    <main class="main-content">

        <div class="topbar">

            <button class="menu-toggle" onclick="toggleSidebar()">
                ☰
            </button>

            <div class="flex-grow-1">
                <h3 class="fw-bold mb-1">
                    <?= esc($title ?? 'SIMRS') ?>
                </h3>

                <small class="text-muted">
                    Sistem Informasi Manajemen Rumah Sakit
                </small>
            </div>

            <div class="user-info">
                <div class="fw-bold">
                    <?= esc(session()->get('nama') ?? 'Pengguna') ?>
                </div>

                <span class="badge bg-primary p-2">
                    <?= esc(session()->get('role') ?? 'Pengguna') ?>
                </span>
            </div>

        </div>

        <?= $this->renderSection('content') ?>

    </main>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('closed');
    }
</script>

</body>
</html>
