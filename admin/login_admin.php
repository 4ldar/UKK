<?php
session_start();
include '../koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, 
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password' 
         AND role='admin'"
    );

    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['admin'] = $data['username'];
        $_SESSION['id_users'] = $data['id_users'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<link rel="stylesheet" href="../style.css">
<div class="container"> 
    <h2>Login Admin</h2>
    <?php
    if(isset($error)){
        echo "<p style='color:red;'>$error</p>";
    }
    ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <br>
    <a href="../login.php">
        <button class="back">Kembali</button>
    </a>
</div>