<?php
include "koneksi.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM stok_keluar WHERE id_keluar='$id'");

header("Location: hapus_stok.php");
exit;
?>
