<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login_user.php");
    exit;
}

$id_transaksi = $_GET['id'];

$query = mysqli_query($conn, "SELECT id_buku FROM transaksi WHERE id_transaksi='$id_transaksi'");
$data = mysqli_fetch_assoc($query);
$id_buku = $data['id_buku'];

mysqli_query($conn, "UPDATE transaksi 
                     SET status='dikembalikan' 
                     WHERE id_transaksi='$id_transaksi'");

mysqli_query($conn, "UPDATE buku 
                     SET stok = stok + 1 
                     WHERE id_buku='$id_buku'");

header("Location: buku_saya.php");
exit;
?>