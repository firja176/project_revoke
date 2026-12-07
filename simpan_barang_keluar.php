<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$kode = $_POST["kode_barang"];
$tgl  = $_POST["tanggal"];
$jml  = $_POST["jumlah"];

/* HITUNG STOK SAAT INI */
$q = mysqli_query($conn,"
SELECT 
 IFNULL(SUM(sm.jumlah),0) AS masuk,
 IFNULL(SUM(sk.jumlah),0) AS keluar
FROM barang b
LEFT JOIN stok_masuk sm ON b.kode_barang = sm.kode_barang
LEFT JOIN stok_keluar sk ON b.kode_barang = sk.kode_barang
WHERE b.kode_barang = '$kode'
");

$d = mysqli_fetch_assoc($q);
$stok = $d["masuk"] - $d["keluar"];

/* VALIDASI */
if($jml > $stok){
    header("Location: barang_keluar.php?status=stok_kurang");
    exit;
}

/* SIMPAN */
$sql = "
INSERT INTO stok_keluar (kode_barang, tanggal, jumlah)
VALUES ('$kode', '$tgl', '$jml')
";

mysqli_query($conn,$sql);

header("Location: barang_keluar.php?status=sukses");
exit;
?>
