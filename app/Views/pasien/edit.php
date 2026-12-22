
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMRS - Edit Pasien</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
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
        }

        .sidebar a:hover {
            background: #294d75;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px;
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

        .card {
            border: none;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                min-width: 200px;
            }

            .sidebar.closed {
                width: 0;
                min-width: 0;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <h4 class="mb-4">SIMRS</h4>
        <hr>

        <p class="small fw-bold">MENU UTAMA</p>

        <a href="<?= site_url('pasien') ?>">
            Data Pasien
        </a>
    </aside>

    <!-- KONTEN -->
    <main class="main-content">

        <div class="d-flex align-items-center gap-3 mb-4">

            <button class="menu-toggle" onclick="toggleSidebar()">
                ☰
            </button>

            <div>
                <h3 class="fw-bold mb-1">Edit Pasien</h3>
                <small class="text-muted">
                    Sistem Informasi Manajemen Rumah Sakit
                </small>
            </div>

        </div>

        <!-- FORM EDIT -->
        <div class="card shadow-sm">

            <div class="card-header bg-white p-3">
                <h5 class="mb-0">Formulir Edit Data Pasien</h5>
            </div>

            <div class="card-body p-4">

                <form action="<?= site_url('pasien/update/' . $pasien['id_pasien']) ?>"
                      method="post">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text"
                               name="nama_pasien"
                               class="form-control"
                               value="<?= esc($pasien['nama_pasien']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>

                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki"
                                <?= $pasien['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>
                                Laki-laki
                            </option>

                            <option value="Perempuan"
                                <?= $pasien['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control"
                               value="<?= esc($pasien['tanggal_lahir']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required><?= esc($pasien['alamat']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nomor HP</label>
                        <input type="text"
                               name="no_hp"
                               class="form-control"
                               value="<?= esc($pasien['no_hp']) ?>"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="<?= site_url('pasien') ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </main>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('closed');
    }
</script>

</body>
</html>
