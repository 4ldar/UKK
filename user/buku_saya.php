<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login_user.php");
    exit;
}

$username = $_SESSION['username'];

$user_query = mysqli_query($conn, "SELECT id_users FROM users WHERE username='$username'");
$user_data = mysqli_fetch_assoc($user_query);
$id_user = $user_data['id_users'];

$query = mysqli_query($conn, "
    SELECT transaksi.id_transaksi, buku.judul
    FROM transaksi
    JOIN buku ON transaksi.id_buku = buku.id_buku
    WHERE transaksi.id_users='$id_user'
    AND transaksi.status='dipinjam'
");
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
    <h2>Buku yang Saya Pinjam</h2>
    <a href="dashboard.php">
        <button>Kembali ke Dashboard</button>
    </a>
    <br><br>

    <table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while($data = mysqli_fetch_assoc($query)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['judul']; ?></td>
        <td>
            <a href="kembalikan.php?id=<?php echo $data['id_transaksi']; ?>">
                <button>Kembalikan</button>
            </a>
        </td>
    </tr>
    <?php } ?>
    </table>
</div>
