<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$barang = mysqli_query($conn,"SELECT * FROM barang");
?>
<!DOCTYPE html>
<html>
<head>
<title>Barang Keluar</title>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <span class="app-title">Sistem Inventori Barang</span>
        <span class="divider">|</span>
        <span class="module-title">Barang Keluar</span>
    </div>

    <div class="topbar-right">
        <span class="user-badge">
            <?= $_SESSION["login"]; ?>
        </span>

        <a href="logout.php" class="btn-top-logout">Logout</a>
    </div>
</div>

<div class="container">

<a href="menu.php" class="btn-primary btn-back">⬅ Menu Utama</a>

<?php if(isset($_GET["status"]) && $_GET["status"]=="sukses"){ ?>
<div class="notif success">
    ✅ Data barang keluar berhasil disimpan
    <div class="notif-action">
        <a href="laporan_stok.php" class="btn-primary">📊 Lihat Stok Barang</a>
    </div>
</div>
<?php } ?>

<?php if(isset($_GET["status"]) && $_GET["status"]=="stok_kurang"){ ?>
<div class="notif error">
    ❌ Jumlah keluar melebihi stok yang tersedia
</div>
<?php } ?>

<h2>Input Barang Keluar</h2>

<form method="post" action="simpan_barang_keluar.php">

    <select name="kode_barang" required>
        <option value="">— Pilih Barang —</option>
        <?php while($b = mysqli_fetch_assoc($barang)){ ?>
        <option value="<?= $b['kode_barang'] ?>">
            <?= $b['kode_barang'] ?> — <?= $b['nama_barang'] ?>
        </option>
        <?php } ?>
    </select>

    <input type="date" name="tanggal" required>

    <input type="number" name="jumlah" placeholder="Jumlah Keluar" required>

    <button type="submit">Simpan</button>
</form>

</div>
</body>
</html>
