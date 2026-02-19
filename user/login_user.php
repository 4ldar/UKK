<?php
session_start();
include '../koneksi.php';
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
    <h2>Login Siswa</h2>
    <form action="proses_login_user.php" method="POST">
        Username <br>
        <input type="text" name="username" required> <br><br>

        Password <br>
        <input type="password" name="password" required> <br><br>

        <button type="submit">Login</button>
    </form>
    <br>
    Belum punya akun?
    <a href="register.php">Daftar disini</a>
    <br><br>
    <a href="../login.php">
        <button>Kembali</button>
    </a>
</div>
