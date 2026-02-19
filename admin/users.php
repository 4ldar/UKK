<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login_admin.php");
    exit;
}

if(isset($_POST['tambah'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    mysqli_query($conn, 
        "INSERT INTO users (username, password, role) 
         VALUES ('$username','$password','$role')"
    );

    header("Location: users.php");
    exit;
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM users WHERE id_users='$id'");

    header("Location: users.php");
    exit;
}

if(isset($_POST['update'])){
    $id       = $_POST['id'];
    $password = $_POST['password'];

    mysqli_query($conn, 
        "UPDATE users SET password='$password' WHERE id_users='$id'"
    );

    header("Location: users.php");
    exit;
}

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_page = ceil($total_data / $limit);

$data = mysqli_query($conn, 
    "SELECT * FROM users ORDER BY id_users DESC LIMIT $start, $limit"
);
?>
<link rel="stylesheet" href="../style.css">

<div class="container">
    <h2>Kelola Users</h2>

    <a href="dashboard.php">
        <button>Kembali</button>
    </a>

    <br><br>

    <h3>Tambah User</h3>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <br><br>

    <h3>Daftar Users</h3>

    <table>
    <tr>
        <th>No</th>
        <th>Username</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = $start + 1;
    while($row = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['username']; ?></td>
        <td><?php echo $row['role']; ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id_users']; ?>">
                <input type="password" name="password" placeholder="Password baru" required>
                <button type="submit" name="update">Update</button>
            </form>

            <a href="users.php?hapus=<?php echo $row['id_users']; ?>" 
               onclick="return confirm('Yakin ingin menghapus user ini?');">
                <button>Hapus</button>
            </a>
        </td>
    </tr>
    <?php } ?>
    </table>

    <br>
    <?php
    for($i = 1; $i <= $total_page; $i++){
        echo "<a href='?page=$i'>$i</a> ";
    }
    ?>
</div>
