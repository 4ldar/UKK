<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users 
          WHERE username='$username' 
          AND password='$password'
          AND role='user'";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    $_SESSION['username'] = $username;
    $_SESSION['role'] = "user";
    header("Location: dashboard.php");
} else {
    echo "Login gagal!";
}
?>
