<?php
include "koneksi.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM stok_masuk WHERE id_masuk='$id'");

header("Location: hapus_stok.php");
exit;
?>
