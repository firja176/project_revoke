<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Data Barang</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <span class="app-title">Sistem Inventori Barang</span>
        <span class="divider">|</span>
        <span class="module-title">Input Data Barang</span>
    </div>

    <div class="topbar-right">
        <span class="user-badge">
            <?= $_SESSION["login"]; ?>
        </span>

        <a href="logout.php" class="btn-top-logout">Logout</a>
    </div>
</div>


<div class="container">

    <!-- TOMBOL KEMBALI -->
    <a href="menu.php" class="btn-primary btn-back">⬅ Menu Utama</a>

    <!-- NOTIF BERHASIL DISIMPAN -->
    <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses') { ?>
        <div class="notif success">
            ✅ Data barang berhasil disimpan
            <div class="notif-action">
                <a href="laporan_stok.php" class="btn-primary">
                    📊 Lihat Stok Barang
                </a>
            </div>
        </div>
    <?php } ?>

    <h2>Input Data Barang</h2>

    <form method="post" action="barang_simpan.php">
        <input type="text" name="kode_barang" placeholder="Kode Barang" required>
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        <input type="text" name="satuan" placeholder="Satuan" required>
        <button type="submit">Simpan</button>
    </form>

</div>

</body>
</html>
