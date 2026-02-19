<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login_admin.php");
    exit;
}
if(isset($_POST['tambah'])){
    $judul = $_POST['judul'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO buku (judul, stok) VALUES ('$judul','$stok')");
    header("Location: buku.php");
    exit;
}
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id'");
    header("Location: buku.php");
    exit;
}
if(isset($_POST['update'])){
    $id    = $_POST['id'];
    $judul = $_POST['judul'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, 
        "UPDATE buku 
         SET judul='$judul', stok='$stok' 
         WHERE id_buku='$id'"
    );
    header("Location: buku.php");
    exit;
}
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
    <h2>Kelola Buku</h2>
    <a href="dashboard.php">
        <button>Kembali</button>
    </a>
    <br><br>

    <h3>Tambah Buku</h3>
    <form method="POST">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <br><br>

    <h3>Daftar Buku</h3>
    <table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($conn, "SELECT * FROM buku");
    while($row = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td><?php echo $row['id_buku']; ?></td>
        <td><?php echo $row['judul']; ?></td>
        <td><?php echo $row['stok']; ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id_buku']; ?>">
                <input type="text" name="judul" value="<?php echo $row['judul']; ?>">
                <input type="number" name="stok" value="<?php echo $row['stok']; ?>">
                <button type="submit" name="update">Update</button>
            </form>

            <a href="buku.php?hapus=<?php echo $row['id_buku']; ?>">
                <button>Hapus</button>
            </a>
        </td>
    </tr>
    <?php } ?>
    </table>
</div>
