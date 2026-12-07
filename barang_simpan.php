<?php
include 'koneksi.php';

mysqli_query($conn, "
    INSERT INTO barang (kode_barang, nama_barang, satuan)
    VALUES (
        '$_POST[kode_barang]',
        '$_POST[nama_barang]',
        '$_POST[satuan]'
    )
");

header("Location: barang.php?status=sukses");
exit;
