<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// ==============================
// HITUNG STATISTIK RINGKAS
// ==============================

// total barang
$total_barang = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jml FROM barang")
)["jml"];

// total transaksi masuk
$total_masuk = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT IFNULL(SUM(jumlah),0) AS jml FROM stok_masuk")
)["jml"];

// total transaksi keluar
$total_keluar = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT IFNULL(SUM(jumlah),0) AS jml FROM stok_keluar")
)["jml"];

$username = $_SESSION["login"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ==========================
     TOPBAR DASHBOARD
========================== -->
<div class="topbar">

    <div class="topbar-left">
        <span class="app-title">Sistem Inventori Barang</span>
        <span class="divider">|</span>
        <span class="module-title">Dashboard</span>
    </div>

    <div class="topbar-right">
        <span class="user-badge"><?= $username ?></span>
        <a href="logout.php" class="btn-top-logout">Logout</a>
    </div>

</div>


<!-- ==========================
     DASHBOARD WRAPPER
========================== -->
<div style="max-width:1050px; margin:26px auto;">

    <!-- PANEL INFORMASI -->
    <div style="
        background:#ffffff;
        border:1px solid #d1d5db;
        border-radius:10px;
        padding:16px 18px;
        margin-bottom:14px;
        box-shadow:0 8px 16px rgba(0,0,0,.06);
    ">
        <h3 style="margin-bottom:4px; color:#111827;">
            Selamat datang, <?= $username ?> 👋
        </h3>

        <p style="color:#6b7280; font-size:13px;">
            Sistem ini digunakan untuk mengelola data barang, transaksi stok masuk & keluar,
            serta melihat laporan stok terkini.
        </p>
    </div>


    <!-- PANEL STATISTIK -->
    <div style="
        display:grid;
        grid-template-columns: repeat(3, 1fr);
        gap:12px;
        margin-bottom:18px;
    ">

        <div style="
            background:#ffffff;
            border:1px solid #d1d5db;
            border-radius:10px;
            padding:12px 14px;
        ">
            <p style="color:#6b7280; font-size:12px;">Total Barang</p>
            <h2 style="margin-top:4px; color:#111827;"><?= $total_barang ?></h2>
        </div>

        <div style="
            background:#ffffff;
            border:1px solid #d1d5db;
            border-radius:10px;
            padding:12px 14px;
        ">
            <p style="color:#6b7280; font-size:12px;">Total Barang Masuk</p>
            <h2 style="margin-top:4px; color:#1d4ed8;"><?= $total_masuk ?></h2>
        </div>

        <div style="
            background:#ffffff;
            border:1px solid #d1d5db;
            border-radius:10px;
            padding:12px 14px;
        ">
            <p style="color:#6b7280; font-size:12px;">Total Barang Keluar</p>
            <h2 style="margin-top:4px; color:#b91c1c;"><?= $total_keluar ?></h2>
        </div>

    </div>


    <!-- ==========================
         MENU UTAMA
    ========================== -->
    <div class="container">

        <h2>Menu Utama</h2>

        <div class="menu">

            <a href="barang.php" class="menu-card">
                🗂️ Input Data Barang
            </a>

            <a href="barang_masuk.php" class="menu-card">
                ➕ Input Barang Masuk
            </a>

            <a href="barang_keluar.php" class="menu-card">
                📤 Input Barang Keluar
            </a>

            <a href="laporan_stok.php" class="menu-card">
                📊 Lihat Stok Barang
            </a>

            <a href="hapus_stok.php" class="menu-card">
                🗑️ Hapus Data Stok
            </a>

        </div>

    </div>

</div>

</body>
</html>
