<?php
require '../config/koneksi.php';require '../config/functions.php';wajibAdmin();
if($_SERVER['REQUEST_METHOD']!=='POST')go('index.php');
$id=filter_input(INPUT_POST,'order_id',FILTER_VALIDATE_INT);$status=$_POST['status']??'';$allowed=['Menunggu Verifikasi','Lunas','Ditolak'];
if(!$id||!in_array($status,$allowed,true)){$_SESSION['flash_admin']='Data status tidak valid.';go('index.php');}
try{
 $pdo->beginTransaction();$s=$pdo->prepare("SELECT * FROM orders WHERE id=? FOR UPDATE");$s->execute([$id]);$o=$s->fetch();if(!$o)throw new RuntimeException('Pesanan tidak ditemukan.');
 if((int)$o['stok_dikurangi']===1&&$status!=='Lunas')throw new RuntimeException('Pesanan yang sudah Lunas tidak dapat diubah ke status lain.');
 if($status==='Lunas'&&(int)$o['stok_dikurangi']===0){
  $q=$pdo->prepare("SELECT kuota FROM destinations WHERE id=? FOR UPDATE");$q->execute([$o['destination_id']]);$d=$q->fetch();
  if(!$d||(int)$d['kuota']<(int)$o['jumlah_tiket'])throw new RuntimeException('Kuota tidak mencukupi, pesanan belum dapat dilunaskan.');
  $u=$pdo->prepare("UPDATE destinations SET kuota=kuota-? WHERE id=?");$u->execute([$o['jumlah_tiket'],$o['destination_id']]);
  $u=$pdo->prepare("UPDATE orders SET status='Lunas',stok_dikurangi=1 WHERE id=?");$u->execute([$id]);
 }else{$u=$pdo->prepare("UPDATE orders SET status=? WHERE id=?");$u->execute([$status,$id]);}
 $pdo->commit();$_SESSION['flash_admin']='Status pesanan berhasil diperbarui.';
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$_SESSION['flash_admin']=$e->getMessage();}
go('index.php');
