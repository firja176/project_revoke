<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if(
    empty($_POST["kode_barang"]) ||
    empty($_POST["tanggal"]) ||
    empty($_POST["jumlah"])
){
    header("Location: barang_masuk.php?status=failed");
    exit;
}

$kode = $_POST["kode_barang"];
$tgl  = $_POST["tanggal"];
$jml  = $_POST["jumlah"];

$sql = "
INSERT INTO stok_masuk (kode_barang, tanggal, jumlah)
VALUES ('$kode', '$tgl', '$jml')
";

if(!mysqli_query($conn,$sql)){
    header("Location: barang_masuk.php?status=sql_error");
    exit;
}

header("Location: barang_masuk.php?status=sukses");
exit;
?>
