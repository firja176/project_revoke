<?php
session_start();
require "koneksi.php";

if(isset($_SESSION["login"])){
    header("Location: menu.php");
    exit;
}

$message = "";

if(isset($_POST["login"])){

    $username = trim($_POST["username"]);
    $password = md5(trim($_POST["password"]));

    $q = mysqli_query($conn,"
        SELECT * FROM users
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($q) > 0){
        $_SESSION["login"] = $username;
        header("Location: menu.php");
        exit;
    } else {
        $message = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login Aplikasi Stok</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-bg">

<div class="login-card">

    <h2 class="login-title">🔐 Login Sistem Stok Barang</h2>
    <p class="login-subtitle">Masuk untuk mengakses sistem</p>

    <?php if($message != "") { ?>
        <div class="login-alert">
            ⚠ <?= $message ?>
        </div>
    <?php } ?>

    <form method="post">

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button name="login" class="btn-login">Masuk</button>

    </form>

    <p class="login-footer">
        Sistem Inventori Barang — Project Basis Data
    </p>

</div>

</body>
</html>
