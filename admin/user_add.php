<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit; 
}

include '../config/koneksi.php'; // koneksi mysqli
include '../includes/header-dash.php';

if (isset($_POST['save'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pw    = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    mysqli_query($conn, "
        INSERT INTO user (nama, email, password, role)
        VALUES ('$nama', '$email', '$pw', '$role')
    ");

    header("Location: user_list.php?msg=User ditambahkan");
    exit;
}
?>


<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand fw-bold text-warning">Tambah User</span>
        <a href="user_list.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Tambah User</div>
        <div class="card-body">

            <form method="POST">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control mb-3" required>

                <label>Email</label>
                <input type="email" name="email" class="form-control mb-3" required>

                <label>Password</label>
                <input type="password" name="password" class="form-control mb-3" required>

                <label>Role</label>
                <select name="role" class="form-select mb-4">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>

                <button name="save" class="btn btn-primary w-100">Simpan</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>
