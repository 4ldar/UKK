<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    echo "Username sudah dipakai!";
    exit;
}

$query = "INSERT INTO users (username, password, role)
          VALUES ('$username', '$password', 'user')";

if(mysqli_query($conn, $query)){
    $_SESSION['username'] = $username;
    $_SESSION['role'] = "user";
    header("Location: dashboard.php");
} else {
    echo "Gagal daftar!";
}
?>