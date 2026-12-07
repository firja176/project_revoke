<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// ==============================
// LOAD DATA RIWAYAT MASUK
// ==============================
$riwayat_masuk = mysqli_query($conn, "
    SELECT 
        sm.id_masuk,
        sm.tanggal,
        sm.kode_barang,
        b.nama_barang,
        sm.jumlah
    FROM stok_masuk sm
    LEFT JOIN barang b ON sm.kode_barang = b.kode_barang
    ORDER BY sm.tanggal DESC
");

// ==============================
// LOAD DATA RIWAYAT KELUAR
// ==============================
$riwayat_keluar = mysqli_query($conn, "
    SELECT 
        sk.id_keluar,
        sk.tanggal,
        sk.kode_barang,
        b.nama_barang,
        sk.jumlah
    FROM stok_keluar sk
    LEFT JOIN barang b ON sk.kode_barang = b.kode_barang
    ORDER BY sk.tanggal DESC
");

// ==============================
// DATA BARANG + STOK AKHIR
// ==============================
$barang = mysqli_query($conn, "
SELECT 
    b.kode_barang,
    b.nama_barang,
    b.satuan,

    IFNULL(SUM(sm.jumlah),0) AS total_masuk,
    IFNULL(SUM(sk.jumlah),0) AS total_keluar,

    (IFNULL(SUM(sm.jumlah),0) - IFNULL(SUM(sk.jumlah),0)) AS stok_akhir

FROM barang b
LEFT JOIN stok_masuk sm ON b.kode_barang = sm.kode_barang
LEFT JOIN stok_keluar sk ON b.kode_barang = sk.kode_barang
GROUP BY 
    b.kode_barang,
    b.nama_barang,
    b.satuan
ORDER BY b.kode_barang ASC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Hapus Data Stok</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">

    <div class="topbar-left">
        <span class="app-title">Sistem Inventori Barang</span>
        <span class="divider">|</span>
        <span class="module-title">Manajemen Data Stok</span>
    </div>

    <div class="topbar-right">
        <span class="user-badge"><?= $_SESSION["login"] ?></span>
        <a href="logout.php" class="btn-top-logout">Logout</a>
    </div>

</div>


<div class="container" style="width:95%;max-width:1100px;">

    <a href="menu.php" class="btn-primary btn-back">⬅ Menu Utama</a>

    <h2>Hapus Data Stok Tercatat</h2>

    <p style="text-align:center; color:#b45309; font-size:13px;">
        ⚠ Menghapus data akan mempengaruhi laporan stok
    </p>


<!-- ==========================
     NOTIFIKASI
========================== -->
<?php if(isset($_GET["msg"]) && $_GET["msg"] == "hapus_ok"){ ?>
    <div class="notif success">
        ✔ Data barang berhasil dihapus
    </div>
<?php } ?>

<?php if(isset($_GET["msg"]) && $_GET["msg"] == "gagal"){ ?>
    <div class="notif error">
        ❌ Barang tidak bisa dihapus karena stok masih tersisa
    </div>
<?php } ?>



<!-- ==========================
     RIWAYAT BARANG MASUK
========================== -->
<h3>📥 Riwayat Barang Masuk</h3>

<table cellpadding="10" cellspacing="0">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Jumlah Masuk</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($r = mysqli_fetch_assoc($riwayat_masuk)){ ?>
<tr>
<td align="center"><?= $no++ ?></td>
<td><?= $r['tanggal'] ?></td>
<td><?= $r['kode_barang'] ?></td>
<td><?= $r['nama_barang'] ?></td>
<td align="center"><?= $r['jumlah'] ?></td>

<td align="center">
    <a onclick="return confirm('Yakin ingin menghapus riwayat ini?');"
       class="btn-primary"
       style="background:#dc2626;"
       href="hapus_transaksi_masuk.php?id=<?= $r['id_masuk'] ?>">
       Hapus
    </a>
</td>

</tr>
<?php } ?>
</table>



<!-- ==========================
     RIWAYAT BARANG KELUAR
========================== -->
<br>
<h3>📤 Riwayat Barang Keluar</h3>

<table cellpadding="10" cellspacing="0">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Jumlah Keluar</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($r = mysqli_fetch_assoc($riwayat_keluar)){ ?>
<tr>
<td align="center"><?= $no++ ?></td>
<td><?= $r['tanggal'] ?></td>
<td><?= $r['kode_barang'] ?></td>
<td><?= $r['nama_barang'] ?></td>
<td align="center"><?= $r['jumlah'] ?></td>

<td align="center">
    <a onclick="return confirm('Yakin ingin menghapus riwayat ini?');"
       class="btn-primary"
       style="background:#dc2626;"
       href="hapus_transaksi_keluar.php?id=<?= $r['id_keluar'] ?>">
       Hapus
    </a>
</td>

</tr>
<?php } ?>
</table>



<!-- ==========================
     DATA BARANG — DELETE ONLY IF STOK = 0
========================== -->
<br>
<h3>📦 Data Barang Terdaftar</h3>

<table cellpadding="10" cellspacing="0">
<tr>
<th>No</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Satuan</th>
<th>Stok Akhir</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($b = mysqli_fetch_assoc($barang)){ ?>
<tr>

<td align="center"><?= $no++ ?></td>
<td><?= $b['kode_barang'] ?></td>
<td><?= $b['nama_barang'] ?></td>
<td><?= $b['satuan'] ?></td>

<td align="center">
<b style="color:<?= $b['stok_akhir'] != 0 ? 'red' : '#065f46' ?>">
<?= $b['stok_akhir'] ?>
</b>
</td>

<td align="center">
<?= $b['stok_akhir'] == 0 
    ? "<span style='color:#047857;font-weight:600;'>Aman dihapus</span>"
    : "<span style='color:#b91c1c;font-weight:600;'>Tidak bisa dihapus</span>"
?>
</td>

<td align="center">

<?php if($b['stok_akhir'] == 0){ ?>

<a onclick="return confirm('Hapus barang ini secara permanen?');"
   href="hapus_barang_proses.php?kode=<?= $b['kode_barang'] ?>"
   class="btn-primary"
   style="background:#dc2626;">
   Hapus Barang
</a>

<?php } else { ?>

<button disabled class="btn-primary" style="background:#9ca3af;">
    Dikunci
</button>

<?php } ?>

</td>

</tr>
<?php } ?>
</table>

</div>

</body>
</html>
