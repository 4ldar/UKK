<?php
include 'koneksi.php';
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Selamat Datang di Web Perpustakaan</h2>

    <p style="text-align:center; margin-bottom:30px;">
        Silakan pilih jenis login
    </p>

    <div style="text-align:center;">
        <a href="admin/login_admin.php">
            <button>Login Admin</button>
        </a>

        <a href="user/login_user.php">
            <button>Login Siswa</button>
        </a>
    </div>
</div>
