<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login_admin.php");
    exit;
}
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
    <a href="../logout.php">
        <button>Logout</button>
    </a>
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <?php echo $_SESSION['admin']; ?></p>
    <br>
    <a href="users.php">
        <button>Kelola Users</button>
    </a>
    <a href="buku.php">
        <button>Kelola Buku</button>
    </a>
    <a href="kelola_transaksi.php">
        <button>Kelola Transaksi</button>
    </a>
    <br><br>
</div>