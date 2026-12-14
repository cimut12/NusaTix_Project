<?php
require 'config/koneksi.php'; require 'config/functions.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $s=$pdo->prepare("SELECT * FROM destinations WHERE id=?");$s->execute([$id]);$d=$s->fetch();if(!$d)go('index.php');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pesan Tiket</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-dark nav-main"><div class="container"><a class="navbar-brand" href="index.php">NusaTix</a><a class="btn btn-outline-light btn-sm" href="index.php">Kembali</a></div></nav>
<div class="container py-5"><div class="card form-card mx-auto" style="max-width:760px"><div class="card-body p-4 p-md-5"><h2 class="section-title">Form Pemesanan</h2><h5><?= e($d['nama']) ?></h5><p class="text-secondary"><?= e($d['lokasi']) ?> · <?= rupiah($d['harga']) ?> / tiket · Kuota <?= (int)$d['kuota'] ?></p>
<?php if(!empty($_SESSION['flash_error'])): ?><div class="alert alert-danger"><?= e($_SESSION['flash_error']);unset($_SESSION['flash_error']); ?></div><?php endif; ?>
<form action="simpan_pesanan.php" method="post" enctype="multipart/form-data"><input type="hidden" name="destination_id" value="<?= (int)$d['id'] ?>">
<div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="nama_pemesan" maxlength="120" required></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div><div class="col-md-6 mb-3"><label class="form-label">Nomor HP</label><input class="form-control" name="no_hp" required></div></div>
<div class="mb-3"><label class="form-label">Jumlah tiket</label><input type="number" class="form-control" name="jumlah_tiket" min="1" max="<?= (int)$d['kuota'] ?>" value="1" required></div>
<div class="mb-3"><label class="form-label">Bukti pembayaran</label><input type="file" class="form-control" name="bukti_bayar" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required><div class="form-text">JPG, JPEG, PNG. Maksimal 2 MB.</div></div>
<div class="alert alert-info">Pesanan akan menunggu verifikasi admin.</div><button class="btn btn-primary w-100">Kirim Pemesanan</button></form></div></div></div></body></html>
