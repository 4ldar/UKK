<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login_user.php");
    exit;
}
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
    <a href="../logout.php">
        <button>Logout</button>
    </a>
    <h2>Dashboard Siswa</h2>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>

    <br><br>

    <h3>Daftar Buku</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

    <?php
    $query = mysqli_query($conn, "SELECT * FROM buku");
    $no = 1;

    while($data = mysqli_fetch_assoc($query)){
    ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['stok']; ?></td>
            <td>
                <a href="pinjam.php?id=<?php echo $data['id_buku']; ?>">
                    <button>Pinjam</button>
                </a>
            </td>
        </tr>
    <?php } ?>

    </table>
    <br><br>

    <a href="buku_saya.php">
        <button>Buku Saya</button>
    </a>
</div>

