<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id = $_GET["id"];

mysqli_query($conn,"
DELETE FROM stok_keluar
WHERE id_keluar='$id'
");

header("Location: hapus_stok.php");
exit;
?>
