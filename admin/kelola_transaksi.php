<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: login_admin.php");
    exit;
}

$status = "";
$where = "";

if(isset($_GET['status']) && $_GET['status'] != ""){
    $status = $_GET['status'];
    $where = "WHERE transaksi.status='$status'";
}

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_query = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM transaksi
    JOIN users ON transaksi.id_users = users.id_users
    JOIN buku ON transaksi.id_buku = buku.id_buku
    $where
");

$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_page = ceil($total_data / $limit);

$query = mysqli_query($conn, "
    SELECT transaksi.id_transaksi,
           users.username,
           buku.judul,
           transaksi.status
    FROM transaksi
    JOIN users ON transaksi.id_users = users.id_users
    JOIN buku ON transaksi.id_buku = buku.id_buku
    $where
    ORDER BY transaksi.id_transaksi DESC
    LIMIT $start, $limit
");
?>

<link rel="stylesheet" href="../style.css">

<div class="container">
    <h2>Kelola Transaksi</h2>

    <a href="dashboard.php">
        <button>Kembali ke Dashboard</button>
    </a>

    <br><br>

    <b>Filter:</b>
    <a href="?"><button>Semua</button></a> |
    <a href="?status=dipinjam"><button>Dipinjam</button></a> |
    <a href="?status=dikembalikan"><button>Dikembalikan</button></a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Judul Buku</th>
            <th>Status</th>
        </tr>

        <?php
        $no = $start + 1;
        while($data = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['username']; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['status']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <?php
    for($i = 1; $i <= $total_page; $i++){
        if($status != ""){
            echo "<a href='?page=$i&status=$status'>$i</a> ";
        } else {
            echo "<a href='?page=$i'>$i</a> ";
        }
    }
    ?>
</div>
