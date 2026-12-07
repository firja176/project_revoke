<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

/*
   Laporan stok FINAL (tanpa is_deleted)
   - Urut kode barang ASC
   - Compatible strict mode
*/

$sql = "
SELECT 
    b.kode_barang,
    b.nama_barang,
    b.satuan,

    IFNULL(SUM(sm.jumlah), 0) AS total_masuk,
    IFNULL(SUM(sk.jumlah), 0) AS total_keluar,

    (IFNULL(SUM(sm.jumlah), 0) - IFNULL(SUM(sk.jumlah), 0)) AS stok_akhir

FROM barang b

LEFT JOIN stok_masuk sm 
    ON b.kode_barang = sm.kode_barang

LEFT JOIN stok_keluar sk 
    ON b.kode_barang = sk.kode_barang

GROUP BY 
    b.kode_barang,
    b.nama_barang,
    b.satuan

ORDER BY b.kode_barang ASC
";

$query = mysqli_query($conn, $sql);

if(!$query){
    die("SQL ERROR : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <span class="app-title">Sistem Inventori Barang</span>
        <span class="divider">|</span>
        <span class="module-title">Laporan Stok Barang</span>
    </div>

    <div class="topbar-right">
        <span class="user-badge">
            <?= htmlspecialchars($_SESSION["login"]); ?>
        </span>
        <a href="logout.php" class="btn-top-logout">Logout</a>
    </div>
</div>

<div class="container" style="width:90%;">

    <a href="menu.php" class="btn-primary btn-back">⬅ Menu Utama</a>

    <h2>Laporan Stok Barang</h2>

    <table cellpadding="10" cellspacing="0" border="1" width="100%">
        <tr style="background:#f3f4f6">
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama</th>
            <th>Satuan</th>
            <th>Total Masuk</th>
            <th>Total Keluar</th>
            <th>Stok Akhir</th>
        </tr>

        <?php
        $no = 1;

        if(mysqli_num_rows($query) == 0){
            echo "<tr>
                    <td colspan='7' align='center'>
                        Belum ada data stok yang tercatat.
                    </td>
                  </tr>";
        }

        while($row = mysqli_fetch_assoc($query)){
            $stok = $row["stok_akhir"];
        ?>
        <tr>
            <td align="center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["kode_barang"]) ?></td>
            <td><?= htmlspecialchars($row["nama_barang"]) ?></td>
            <td><?= htmlspecialchars($row["satuan"]) ?></td>
            <td align="center"><?= $row["total_masuk"] ?></td>
            <td align="center"><?= $row["total_keluar"] ?></td>
            <td align="center">
                <b style="color:<?= ($stok < 0 ? 'red' : '#047857') ?>">
                    <?= $stok ?>
                </b>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
