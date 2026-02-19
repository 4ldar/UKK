<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login_user.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$id_buku = $_GET['id'];
$username = $_SESSION['username'];

$user_query = mysqli_query($conn, "SELECT id_users FROM users WHERE username='$username'");
$user_data = mysqli_fetch_assoc($user_query);
$id_user = $user_data['id_users'];

$buku_query = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
$buku_data = mysqli_fetch_assoc($buku_query);

if(!$buku_data){
    echo "<script>
            alert('Buku tidak ditemukan!');
            window.location='dashboard.php';
          </script>";
    exit;
}

$cek_pinjam = mysqli_query($conn, "
    SELECT * FROM transaksi 
    WHERE id_users='$id_user' 
    AND id_buku='$id_buku' 
    AND status='dipinjam'
");

if(mysqli_num_rows($cek_pinjam) > 0){
    echo "<script>
            alert('Kamu sudah meminjam buku ini dan belum mengembalikannya!');
            window.location='dashboard.php';
          </script>";
    exit;
}

if($buku_data['stok'] > 0){

    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");

    mysqli_query($conn, "INSERT INTO transaksi (id_users, id_buku, status) 
                         VALUES ('$id_user', '$id_buku', 'dipinjam')");

    header("Location: dashboard.php");
    exit;

} else {
    echo "<script>
        alert('Stok buku habis!');
        window.location='dashboard.php';
      </script>";
exit;
}
?>
