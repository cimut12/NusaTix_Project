<?php
require 'config/koneksi.php';require 'config/functions.php';
function gagal($m){$_SESSION['flash_error']=$m;go('pesan.php?id='.(int)($_POST['destination_id']??0));}
if($_SERVER['REQUEST_METHOD']!=='POST')go('index.php');
$id=filter_input(INPUT_POST,'destination_id',FILTER_VALIDATE_INT);$nama=trim($_POST['nama_pemesan']??'');$email=trim($_POST['email']??'');$hp=trim($_POST['no_hp']??'');$qty=filter_input(INPUT_POST,'jumlah_tiket',FILTER_VALIDATE_INT);
if(!$id||$nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$hp===''||!$qty||$qty<1)gagal('Data pemesanan tidak valid.');
if(!isset($_FILES['bukti_bayar'])||$_FILES['bukti_bayar']['error']!==UPLOAD_ERR_OK)gagal('Bukti pembayaran wajib diunggah.');
$f=$_FILES['bukti_bayar'];if($f['size']>2*1024*1024)gagal('Ukuran file maksimal 2 MB.');
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$types=['image/jpeg'=>'jpg','image/png'=>'png'];if(!isset($types[$mime]))gagal('Hanya menerima JPG, JPEG, atau PNG.');
$q=$pdo->prepare("SELECT harga,kuota FROM destinations WHERE id=?");$q->execute([$id]);$d=$q->fetch();if(!$d)gagal('Destinasi tidak ditemukan.');if($qty>$d['kuota'])gagal('Jumlah tiket melebihi kuota tersedia.');
$dir=__DIR__.'/uploads/bukti';if(!is_dir($dir)&&!mkdir($dir,0755,true))gagal('Folder upload gagal dibuat.');
$filename=bin2hex(random_bytes(16)).'.'.$types[$mime];$path=$dir.'/'.$filename;if(!move_uploaded_file($f['tmp_name'],$path))gagal('Gagal menyimpan bukti.');
$code='NST-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
try{$ins=$pdo->prepare("INSERT INTO orders(kode_pesanan,destination_id,nama_pemesan,email,no_hp,jumlah_tiket,total_bayar,bukti_bayar) VALUES(?,?,?,?,?,?,?,?)");$ins->execute([$code,$id,$nama,$email,$hp,$qty,$qty*$d['harga'],'uploads/bukti/'.$filename]);}
catch(Throwable $e){@unlink($path);exit('Pesanan gagal disimpan.');}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pemesanan Berhasil</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body><div class="container py-5"><div class="card form-card mx-auto text-center" style="max-width:600px"><div class="card-body p-5"><div class="success-icon">✓</div><h2 class="section-title mt-3">Pemesanan berhasil!</h2><p>Simpan kode pesanan ini:</p><h4 class="text-primary"><?= e($code) ?></h4><span class="badge text-bg-warning">Menunggu Verifikasi</span><div><a href="index.php" class="btn btn-primary mt-4">Kembali ke Katalog</a></div></div></div></div></body></html>
