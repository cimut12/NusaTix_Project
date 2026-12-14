<?php
require 'config/koneksi.php';
require 'config/functions.php';

// Validasi ID wisata
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit('Destinasi wisata tidak ditemukan.');
}

// Ambil data wisata
$stmt = $pdo->prepare("
    SELECT * FROM destinations
    WHERE id = :id
    LIMIT 1
");

$stmt->execute(['id' => $id]);
$wisata = $stmt->fetch();

if (!$wisata) {
    http_response_code(404);
    exit('Destinasi wisata tidak ditemukan.');
}

$gambar = !empty($wisata['poster'])
    ? $wisata['poster']
    : 'assets/no-image.svg';

$kuota = (int) $wisata['kuota'];
$harga = (int) $wisata['harga'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($wisata['nama']) ?> | NusaTix</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fc;
            font-family: Arial, sans-serif;
            color: #24334d;
        }

        .navbar {
            background: #10264c;
            padding: 16px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
        }

        .navbar-brand span {
            color: #38bdf8;
        }

        .detail-wrapper {
            max-width: 1100px;
            margin: 45px auto;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .07);
        }

        .detail-image {
            width: 100%;
            height: 440px;
            object-fit: cover;
        }

        .detail-content {
            padding: 30px;
        }

        .location {
            color: #087bd1;
            font-weight: bold;
            font-size: 14px;
        }

        .title-wisata {
            font-size: 32px;
            font-weight: 800;
            color: #14284b;
        }

        .description {
            color: #68768c;
            line-height: 1.9;
            white-space: pre-line;
        }

        .info-box {
            background: #f4f8fd;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
        }

        .info-box i {
            color: #087bd1;
            font-size: 25px;
        }

        .info-label {
            color: #7b879b;
            font-size: 13px;
        }

        .info-value {
            color: #14284b;
            font-size: 18px;
            font-weight: bold;
        }

        .price {
            font-size: 28px;
            font-weight: 800;
            color: #087bd1;
        }

        .btn-primary {
            background: #087bd1;
            border: none;
            border-radius: 9px;
            padding: 13px 20px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #075eaa;
        }

        .footer {
            background: #10264c;
            color: #d8e6f7;
            padding: 30px 0;
            margin-top: 60px;
        }

        @media(max-width: 576px) {
            .detail-image {
                height: 250px;
            }

            .detail-content {
                padding: 20px;
            }

            .title-wisata {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark">
        <div class="container">

            <a class="navbar-brand text-white" href="index.php">
                <i class="bi bi-airplane-engines"></i>
                Nusa<span>Tix</span>
            </a>

            <a href="index.php#destinasi" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>
    </nav>

    <!-- DETAIL WISATA -->
    <main class="container detail-wrapper">

        <div class="mb-4">
            <span class="text-primary fw-bold small">
                INFORMASI DESTINASI
            </span>

            <h2 class="fw-bold mt-2">
                Detail Wisata
            </h2>
        </div>

        <div class="detail-card">

            <!-- FOTO -->
            <img
                src="<?= e($gambar) ?>"
                alt="<?= e($wisata['nama']) ?>"
                class="detail-image"
                onerror="this.onerror=null;this.src='assets/no-image.svg';">

            <div class="detail-content">

                <!-- NAMA DAN LOKASI -->
                <div class="location mb-2">
                    <i class="bi bi-geo-alt-fill"></i>
                    <?= e($wisata['lokasi']) ?>
                </div>

                <h1 class="title-wisata mb-3">
                    <?= e($wisata['nama']) ?>
                </h1>

                <hr>

                <!-- DESKRIPSI -->
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-info-circle text-primary"></i>
                    Tentang Wisata
                </h5>

                <p class="description">
                    <?= e($wisata['deskripsi']) ?>
                </p>

                <hr>

                <!-- INFORMASI -->
                <h5 class="fw-bold mb-3">
                    Informasi Tiket
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="info-box">
                            <i class="bi bi-ticket-perforated"></i>

                            <div class="info-label mt-2">
                                Harga Tiket
                            </div>

                            <div class="info-value">
                                <?= rupiah($harga) ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <i class="bi bi-people"></i>

                            <div class="info-label mt-2">
                                Sisa Kuota
                            </div>

                            <div class="info-value">
                                <?= number_format($kuota, 0, ',', '.') ?> Tiket
                            </div>
                        </div>
                    </div>

                </div>
                <!-- INFORMASI TIKET -->
                <div class="row g-3">
                    <!-- Kode informasi tiket kamu tetap di sini -->
                </div>

                <!-- TAMBAHKAN KODE FASILITAS DI SINI -->

                <!-- PEMESANAN -->
                <div class="mt-4 p-3 rounded-3">
                    <!-- Kode pemesanan kamu tetap di sini -->
                </div>


                <!-- PEMESANAN -->
                <div class="mt-4 p-3 rounded-3" style="background:#eaf3fc">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>
                            <div class="text-secondary small">
                                Harga tiket mulai dari

                            </div>

                            <div class="price">
                                <?= rupiah($harga) ?>
                            </div>
                        </div>

                        <div>
                            <?php if ($kuota > 0): ?>

                                <a
                                    href="pesan.php?id=<?= (int)$wisata['id'] ?>"
                                    class="btn btn-primary">

                                    <i class="bi bi-ticket-perforated"></i>
                                    Pesan Tiket Sekarang

                                </a>

                            <?php else: ?>

                                <button class="btn btn-secondary" disabled>
                                    Kuota Habis
                                </button>

                            <?php endif; ?>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <div class="mt-4">
            <a href="index.php#destinasi" class="text-decoration-none">
                <i class="bi bi-arrow-left"></i>
                Kembali ke daftar wisata
            </a>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="footer text-center">
        <div class="container">

            <h4 class="fw-bold">
                <i class="bi bi-airplane-engines"></i>
                NusaTix
            </h4>

            <p class="small mb-0">
                Temukan pengalaman wisata terbaik bersama NusaTix.
            </p>

            <hr class="border-secondary">

            <small>
                © <?= date('Y') ?> NusaTix.
                Sistem Pemesanan Tiket Wisata.
            </small>

        </div>
    </footer>

</body>

</html>