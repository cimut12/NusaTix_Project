<?php
require 'config/koneksi.php';
require 'config/functions.php';

// Mengambil data destinasi
$items = $pdo->query("
    SELECT * FROM destinations
    ORDER BY id DESC
")->fetchAll();

// Mengambil daftar lokasi secara otomatis
$lokasiList = [];
foreach ($items as $item) {
    $lokasi = trim($item['lokasi']);
    if ($lokasi !== '' && !in_array($lokasi, $lokasiList)) {
        $lokasiList[] = $lokasi;
    }
}
sort($lokasiList);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaTix | Tiket Wisata Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fc;
            font-family: Arial, sans-serif;
        }

        .nav-main {
            background: #10264c;
            padding: 16px 0;
        }

        .navbar-brand {
            font-size: 25px;
            letter-spacing: .5px;
        }

        .navbar-brand span {
            color: #38bdf8;
        }

        .hero {
            background:
                linear-gradient(90deg, rgba(7, 30, 65, .95), rgba(7, 50, 90, .65)),
                url('https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1800&q=85');
            background-size: cover;
            background-position: center;
            padding: 110px 0;
            color: white;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 58px);
            font-weight: 800;
            max-width: 700px;
            line-height: 1.2;
        }

        .hero p {
            max-width: 600px;
            font-size: 17px;
            line-height: 1.8;
            color: #e0edff;
        }

        .hero .btn {
            padding: 13px 25px;
            border-radius: 10px;
            font-weight: bold;
        }

        .section-title {
            font-weight: 800;
            color: #14284b;
        }

        .section-subtitle {
            color: #7b879b;
        }

        /* FILTER */
        .filter-box {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .06);
            margin-bottom: 30px;
        }

        .filter-box .form-control,
        .filter-box .form-select {
            min-height: 48px;
            border-radius: 9px;
        }

        .destination-card {
            border: none;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .06);
            transition: .3s;
        }

        .destination-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        }

        .poster {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card-body {
            padding: 22px;
        }

        .destination-card h5 {
            color: #14284b;
            font-weight: 800;
        }

        .location {
            color: #1685d4;
            font-size: 13px;
            font-weight: bold;
        }

        .price {
            color: #087bd1;
            font-size: 19px;
            font-weight: 800;
        }

        .quota {
            color: #8490a5;
            font-size: 12px;
        }

        .btn-primary {
            background: #087bd1;
            border: none;
            border-radius: 9px;
            padding: 11px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #075eaa;
        }

        .info-section {
            background: #eaf3fc;
            padding: 65px 0;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            height: 100%;
        }

        .info-icon {
            font-size: 30px;
            color: #087bd1;
        }

        .footer {
            background: #10264c;
            color: #d8e6f7;
            padding: 35px 0;
        }

        .footer strong {
            color: white;
        }

        .empty-result {
            display: none;
            background: white;
            padding: 45px 20px;
            border-radius: 15px;
            text-align: center;
        }

        @media(max-width:576px) {
            .hero {
                padding: 75px 0;
            }

            .hero h1 {
                font-size: 35px;
            }

            .poster {
                height: 200px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark nav-main">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-airplane-engines"></i>
                Nusa<span>Tix</span>
            </a>

            <div class="d-flex gap-2">
                <a href="#destinasi" class="btn btn-outline-light btn-sm">
                    Destinasi
                </a>
                <a href="admin/login.php" class="btn btn-light btn-sm fw-bold">
                    <i class="bi bi-person-circle"></i>
                    Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">
        <div class="container">
            <span class="badge bg-warning text-dark mb-3 p-2">
                <i class="bi bi-stars"></i>
                Liburan Jadi Lebih Mudah
            </span>

            <h1>Temukan Wisata Favoritmu di Indonesia.</h1>

            <p class="mt-3">
                Jelajahi berbagai destinasi wisata menarik.
                Pesan tiket dengan mudah, cepat, dan praktis
                hanya melalui NusaTix.
            </p>

            <a href="#destinasi" class="btn btn-light text-primary mt-3">
                Jelajahi Destinasi
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </header>

    <!-- KATALOG -->
    <main class="container py-5" id="destinasi">

        <div class="mb-4">
            <span class="text-primary fw-bold small">
                DESTINASI PILIHAN
            </span>

            <h2 class="section-title mt-2">
                Jelajahi Destinasi Wisata
            </h2>

            <p class="section-subtitle">
                Temukan tempat wisata favorit untuk liburan berikutnya.
            </p>
        </div>

        <!-- PENCARIAN DAN FILTER -->
        <div class="filter-box">
            <div class="row g-3">

                <div class="col-lg-5">
                    <label class="form-label fw-bold">
                        Cari Wisata
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="searchWisata"
                            class="form-control"
                            placeholder="Cari nama atau lokasi wisata...">
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">
                        Filter Lokasi
                    </label>
                    <select id="filterLokasi" class="form-select">
                        <option value="">Semua Lokasi</option>
                        <?php foreach ($lokasiList as $lokasi): ?>
                            <option value="<?= e($lokasi) ?>">
                                <?= e($lokasi) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">
                        Harga Tiket
                    </label>
                    <select id="filterHarga" class="form-select">
                        <option value="">Semua Harga</option>
                        <option value="murah">Di bawah Rp50.000</option>
                        <option value="sedang">Rp50.000 - Rp150.000</option>
                        <option value="mahal">Di atas Rp150.000</option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex align-items-end">
                    <button
                        type="button"
                        class="btn btn-outline-secondary w-100"
                        onclick="resetFilter()">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary">
                <i class="bi bi-geo-alt"></i>
                Hasil wisata:
                <strong id="jumlahWisata"><?= count($items) ?></strong>
            </span>
        </div>

        <div class="row g-4" id="daftarWisata">

            <?php foreach ($items as $d): ?>

                <div
                    class="col-md-6 col-lg-4 wisata-item"
                    data-nama="<?= e(mb_strtolower($d['nama'])) ?>"
                    data-lokasi="<?= e($d['lokasi']) ?>"
                    data-harga="<?= (int)$d['harga'] ?>">

                    <div class="card destination-card h-100">

                        <img
                            class="card-img-top poster"
                            src="<?= e($d['poster'] ?: 'assets/no-image.svg') ?>"
                            alt="<?= e($d['nama']) ?>"
                            onerror="this.onerror=null;this.src='assets/no-image.svg';">

                        <div class="card-body d-flex flex-column">

                            <div class="location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <?= e($d['lokasi']) ?>
                            </div>

                            <h5 class="mt-2">
                                <?= e($d['nama']) ?>
                            </h5>

                            <p class="text-secondary small flex-grow-1">
                                <?= e($d['deskripsi']) ?>
                            </p>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="price">
                                    <?= rupiah($d['harga']) ?>
                                </div>

                                <div class="quota">
                                    <i class="bi bi-ticket-perforated"></i>
                                    <?= (int)$d['kuota'] ?> tiket
                                </div>
                            </div>

                            <?php if ((int)$d['kuota'] > 0): ?>
                                <div class="d-flex gap-2">

                                    <a href="detail.php?id=<?= (int)$d['id'] ?>"
                                        class="btn btn-outline-primary w-50">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>

                                    <?php if ((int)$d['kuota'] > 0): ?>

                                        <a href="pesan.php?id=<?= (int)$d['id'] ?>"
                                            class="btn btn-primary w-50">
                                            Pesan Tiket
                                        </a>

                                    <?php else: ?>

                                        <button class="btn btn-secondary w-50" disabled>
                                            Kuota Habis
                                        </button>

                                    <?php endif; ?>

                                </div>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    Kuota Habis
                                </button>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <div class="empty-result mt-4" id="hasilKosong">
            <i class="bi bi-search fs-1 text-secondary"></i>
            <h5 class="fw-bold mt-3">Wisata Tidak Ditemukan</h5>
            <p class="text-secondary mb-0">
                Coba gunakan nama atau lokasi wisata yang berbeda.
            </p>
        </div>

    </main>

    <!-- KEUNGGULAN -->
    <section class="info-section">
        <div class="container">

            <div class="text-center mb-4">
                <span class="text-primary fw-bold small">
                    KENAPA NUSATIX?
                </span>

                <h2 class="section-title mt-2">
                    Pesan Tiket Lebih Praktis
                </h2>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-card text-center">
                        <i class="bi bi-search info-icon"></i>
                        <h5 class="fw-bold mt-3">Pilihan Destinasi</h5>
                        <p class="text-secondary small">
                            Temukan berbagai pilihan destinasi wisata menarik.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card text-center">
                        <i class="bi bi-ticket-perforated info-icon"></i>
                        <h5 class="fw-bold mt-3">Pemesanan Mudah</h5>
                        <p class="text-secondary small">
                            Pesan tiket wisata dengan proses yang sederhana.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card text-center">
                        <i class="bi bi-shield-check info-icon"></i>
                        <h5 class="fw-bold mt-3">Verifikasi Pembayaran</h5>
                        <p class="text-secondary small">
                            Bukti pembayaran diperiksa oleh admin.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container text-center">

            <h4 class="fw-bold">
                <i class="bi bi-airplane-engines"></i>
                NusaTix
            </h4>

            <p class="small mb-2">
                Temukan pengalaman wisata terbaik bersama NusaTix.
            </p>

            <hr class="border-secondary">

            <small>
                © <?= date('Y') ?> NusaTix.
                Sistem Pemesanan Tiket Wisata.
            </small>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const searchWisata = document.getElementById('searchWisata');
        const filterLokasi = document.getElementById('filterLokasi');
        const filterHarga = document.getElementById('filterHarga');

        const wisataItems = document.querySelectorAll('.wisata-item');
        const jumlahWisata = document.getElementById('jumlahWisata');
        const hasilKosong = document.getElementById('hasilKosong');

        function cariWisata() {

            const kataKunci = searchWisata.value.toLowerCase().trim();
            const lokasiDipilih = filterLokasi.value.toLowerCase();
            const hargaDipilih = filterHarga.value;

            let jumlahTampil = 0;

            wisataItems.forEach(item => {

                const nama = item.dataset.nama.toLowerCase();
                const lokasi = item.dataset.lokasi.toLowerCase();
                const harga = Number(item.dataset.harga);

                const cocokKata =
                    nama.includes(kataKunci) ||
                    lokasi.includes(kataKunci);

                const cocokLokasi =
                    lokasiDipilih === '' ||
                    lokasi === lokasiDipilih;

                let cocokHarga = true;

                if (hargaDipilih === 'murah') {
                    cocokHarga = harga < 50000;
                } else if (hargaDipilih === 'sedang') {
                    cocokHarga = harga >= 50000 && harga <= 150000;
                } else if (hargaDipilih === 'mahal') {
                    cocokHarga = harga > 150000;
                }

                if (cocokKata && cocokLokasi && cocokHarga) {
                    item.style.display = '';
                    jumlahTampil++;
                } else {
                    item.style.display = 'none';
                }

            });

            jumlahWisata.textContent = jumlahTampil;
            hasilKosong.style.display = jumlahTampil === 0 ? 'block' : 'none';
        }

        function resetFilter() {
            searchWisata.value = '';
            filterLokasi.value = '';
            filterHarga.value = '';
            cariWisata();
        }

        searchWisata.addEventListener('input', cariWisata);
        filterLokasi.addEventListener('change', cariWisata);
        filterHarga.addEventListener('change', cariWisata);
    </script>

</body>

</html>