<?php
session_start();
if(!isset($_SESSION["login"])) exit;

include "koneksi.php";

$kode = $_GET["kode"];

// CEK STOK AKHIR DULU
$cek = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT 
(IFNULL(SUM(sm.jumlah),0) - IFNULL(SUM(sk.jumlah),0)) AS stok
FROM barang b
LEFT JOIN stok_masuk sm ON b.kode_barang = sm.kode_barang
LEFT JOIN stok_keluar sk ON b.kode_barang = sk.kode_barang
WHERE b.kode_barang = '$kode'
"));

if($cek['stok'] != 0){
    header("Location: hapus_stok.php?msg=gagal");
    exit;
}

// AMAN → HAPUS BARANG
mysqli_query($conn, "DELETE FROM barang WHERE kode_barang='$kode'");

header("Location: hapus_stok.php?msg=hapus_ok");
exit;
?>
