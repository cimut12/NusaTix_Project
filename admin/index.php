<?php
require '../config/koneksi.php';
require '../config/functions.php';
wajibAdmin();

// Mengambil data pesanan
$rows = $pdo->query("
    SELECT o.*, d.nama AS destinasi
    FROM orders o
    JOIN destinations d ON d.id = o.destination_id
    ORDER BY o.dibuat_pada DESC
")->fetchAll();

// Statistik
$total = count($rows);

$pending = $pdo->query("
    SELECT COUNT(*) FROM orders
    WHERE status = 'Menunggu Verifikasi'
")->fetchColumn();

$paid = $pdo->query("
    SELECT COUNT(*) FROM orders
    WHERE status = 'Lunas'
")->fetchColumn();

$rejected = $pdo->query("
    SELECT COUNT(*) FROM orders
    WHERE status = 'Ditolak'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | NusaTix</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fc;
            font-family: Arial, sans-serif;
            color: #243047;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #101c3b;
            padding: 25px 18px;
            color: white;
            z-index: 1000;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 40px;
        }

        .brand span {
            color: #38bdf8;
        }

        .sidebar-label {
            color: #8492b2;
            font-size: 11px;
            font-weight: bold;
            margin: 20px 10px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #bdc9df;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #263c69;
            color: white;
        }

        .sidebar a.active {
            border-left: 4px solid #38bdf8;
        }

        /* MAIN */

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        /* TOPBAR */

        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
            margin-bottom: 30px;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* HEADING */

        .page-title {
            font-weight: bold;
            color: #172554;
        }

        .subtitle {
            color: #8490a5;
            font-size: 14px;
        }

        /* STATISTICS */

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 23px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        .stat-card h2 {
            font-weight: bold;
            font-size: 30px;
            margin-top: 18px;
            color: #172554;
        }

        .stat-card p {
            color: #8490a5;
            margin: 0;
            font-size: 14px;
        }

        /* TABLE */

        .content-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
        }

        .table thead th {
            background: #f3f6fc;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            font-size: 13px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        .proof-thumb {
            width: 55px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3cd;
            color: #997000;
        }

        .status-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .status-rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        /* BUTTON */

        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .search-box {
            max-width: 280px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 13px;
                text-align: center;
                padding: 5px;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
                padding: 14px 5px;
            }

            .sidebar a i {
                font-size: 20px;
            }

            .sidebar-label {
                display: none;
            }

            .main {
                margin-left: 70px;
                padding: 15px;
            }

            .topbar {
                padding: 13px;
            }

            .content-card {
                padding: 14px;
            }

            .search-box {
                max-width: 100%;
            }
        }

        @media(max-width: 500px) {
            .main {
                padding: 10px;
            }

            .topbar {
                flex-wrap: wrap;
                gap: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-airplane-engines"></i>
            Nusa<span>Tix</span>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <a href="index.php" class="active">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        <a href="../index.php">
            <i class="bi bi-globe"></i>
            Website
        </a>

        <div class="sidebar-label">AKUN</div>

        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Keluar
        </a>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h5 class="fw-bold mb-1">Dashboard Admin</h5>
                <small class="text-secondary">
                    Selamat datang di panel NusaTix
                </small>
            </div>

            <div class="user">

                <div class="user-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <strong>
                        <?= e($_SESSION['admin_username']) ?>
                    </strong>
                    <div class="small text-secondary">
                        Administrator
                    </div>
                </div>

            </div>

        </div>

        <!-- TITLE -->

        <div class="mb-4">

            <h3 class="page-title">
                Ringkasan Dashboard
            </h3>

            <p class="subtitle">
                Pantau aktivitas pemesanan tiket wisata NusaTix.
            </p>

        </div>

        <!-- STATISTIK -->

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-top">
                        <p>Total Pesanan</p>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                    </div>

                    <h2><?= $total ?></h2>
                    <p>Seluruh pesanan masuk</p>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-top">
                        <p>Menunggu Verifikasi</p>
                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>

                    <h2><?= (int)$pending ?></h2>
                    <p>Perlu diperiksa admin</p>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-top">
                        <p>Pesanan Lunas</p>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>

                    <h2><?= (int)$paid ?></h2>
                    <p>Pembayaran berhasil</p>

                </div>

            </div>

            <div class="col-md-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-top">
                        <p>Pesanan Ditolak</p>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>

                    <h2><?= (int)$rejected ?></h2>
                    <p>Pembayaran ditolak</p>

                </div>

            </div>

        </div>

        <!-- FLASH MESSAGE -->

        <?php if (!empty($_SESSION['flash_admin'])): ?>

            <div class="alert alert-info alert-dismissible fade show">
                <?= e($_SESSION['flash_admin']); ?>
                <?php unset($_SESSION['flash_admin']); ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>

        <?php endif; ?>

        <!-- TABLE -->

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-receipt text-primary"></i>
                        Manajemen Pesanan
                    </h5>

                    <small class="text-secondary">
                        Daftar seluruh transaksi pemesanan tiket.
                    </small>
                </div>

                <input type="text"
                    id="searchOrder"
                    class="form-control search-box"
                    placeholder="Cari kode atau nama pemesan...">

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="orderTable">

                    <thead>

                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pemesan</th>
                            <th>Destinasi</th>
                            <th>Jumlah</th>
                            <th>Total Bayar</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Verifikasi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!$rows): ?>

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-secondary"></i>

                                    <p class="mt-2 mb-0 text-secondary">
                                        Belum ada pesanan.
                                    </p>

                                </td>
                            </tr>

                        <?php endif; ?>

                        <?php foreach ($rows as $o): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= e($o['kode_pesanan']) ?>
                                    </strong>

                                    <div class="small text-secondary">
                                        <?= e($o['dibuat_pada']) ?>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        <?= e($o['nama_pemesan']) ?>
                                    </strong>

                                    <div class="small text-secondary">
                                        <?= e($o['no_hp']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?= e($o['destinasi']) ?>
                                </td>

                                <td>
                                    <?= (int)$o['jumlah_tiket'] ?> tiket
                                </td>

                                <td>
                                    <strong class="text-primary">
                                        <?= rupiah($o['total_bayar']) ?>
                                    </strong>
                                </td>

                                <td>

                                    <a target="_blank"
                                        rel="noopener"
                                        href="../<?= e($o['bukti_bayar']) ?>">

                                        <img
                                            class="proof-thumb"
                                            src="../<?= e($o['bukti_bayar']) ?>"
                                            alt="Bukti pembayaran">

                                    </a>

                                </td>

                                <td>

                                    <?php if ($o['status'] === 'Lunas'): ?>

                                        <span class="status status-paid">
                                            <i class="bi bi-check-circle"></i>
                                            Lunas
                                        </span>

                                    <?php elseif ($o['status'] === 'Ditolak'): ?>

                                        <span class="status status-rejected">
                                            <i class="bi bi-x-circle"></i>
                                            Ditolak
                                        </span>

                                    <?php else: ?>

                                        <span class="status status-pending">
                                            <i class="bi bi-clock"></i>
                                            Menunggu Verifikasi
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <form method="post"
                                        action="ubah_status.php"
                                        class="d-flex gap-2">

                                        <input type="hidden"
                                            name="order_id"
                                            value="<?= (int)$o['id'] ?>">

                                        <select name="status"
                                            class="form-select form-select-sm"
                                            style="min-width:125px">

                                            <option value="Menunggu Verifikasi"
                                                <?= $o['status'] === 'Menunggu Verifikasi' ? 'selected' : '' ?>>
                                                Menunggu
                                            </option>

                                            <option value="Lunas"
                                                <?= $o['status'] === 'Lunas' ? 'selected' : '' ?>>
                                                Lunas
                                            </option>

                                            <option value="Ditolak"
                                                <?= $o['status'] === 'Ditolak' ? 'selected' : '' ?>>
                                                Ditolak
                                            </option>

                                        </select>

                                        <button type="submit"
                                            class="btn btn-primary btn-sm">

                                            <i class="bi bi-save"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="small text-secondary mt-3">
                <i class="bi bi-info-circle"></i>
                Kuota otomatis berkurang satu kali ketika pesanan menjadi Lunas.
            </div>

        </div>

        <!-- FOOTER -->

        <div class="footer">
            © <?= date('Y') ?> NusaTix. Sistem Pemesanan Tiket Wisata.
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Pencarian pesanan
        document.getElementById('searchOrder').addEventListener('input', function() {

            let keyword = this.value.toLowerCase();

            let rows = document.querySelectorAll('#orderTable tbody tr');

            rows.forEach(function(row) {

                let text = row.innerText.toLowerCase();

                row.style.display = text.includes(keyword) ? '' : 'none';

            });

        });
    </script>

</body>

</html>