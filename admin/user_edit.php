<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit; 
}

include '../config/koneksi.php'; // koneksi mysqli

$id = $_GET['id'] ?? null;
if (!$id) die("User tidak ditemukan.");

// Ambil data user
$result = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id'");
$user = mysqli_fetch_assoc($result);

if (!$user) die("Data user tidak ada.");

if (isset($_POST['update'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    // Jika password diisi
    if (!empty($_POST['password'])) {
        $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "
            UPDATE user 
            SET nama='$nama', email='$email', role='$role', password='$pw'
            WHERE id_user='$id'
        ";
    } else {
        $sql = "
            UPDATE user 
            SET nama='$nama', email='$email', role='$role'
            WHERE id_user='$id'
        ";
    }

    mysqli_query($conn, $sql);

    header("Location: user_list.php?msg=User diupdate");
    exit;
}

include '../includes/header-dash.php';
?>


<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand text-warning fw-bold">Edit User</span>
        <a href="user_list.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Edit User</div>
        <div class="card-body">

            <form method="POST">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $user['nama'] ?>" class="form-control mb-3">

                <label>Email</label>
                <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control mb-3">

                <label>Password Baru (opsional)</label>
                <input type="password" name="password" class="form-control mb-3">

                <label>Role</label>
                <select name="role" class="form-select mb-3">
                    <option <?= $user['role']=='user'?'selected':'' ?> value="user">User</option>
                    <option <?= $user['role']=='admin'?'selected':'' ?> value="admin">Admin</option>
                </select>

                <button name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>
