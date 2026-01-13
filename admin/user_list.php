<?php 
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/header-dash.php';
include '../config/koneksi.php'; // koneksi mysqli

// Ambil data user
$sql = "SELECT * FROM user ORDER BY id_user DESC";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
?>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand fw-bold text-warning">User Management</span>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <?php include '../includes/sidebar.php'; ?>

        <div class="col-md-10 p-4">

            <h2 class="fw-bold mb-4">Kelola User</h2>

            <a href="user_add.php" class="btn btn-primary mb-3">+ Tambah User</a>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']); ?></div>
            <?php endif; ?>

            <div class="table-responsive shadow-sm">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="180px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($data as $u): ?>
                        <tr class="text-center align-middle">
                            <td><?= $u['id_user']; ?></td>
                            <td><?= htmlspecialchars($u['nama']); ?></td>
                            <td><?= htmlspecialchars($u['email']); ?></td>
                            <td><span class="badge bg-info"><?= $u['role']; ?></span></td>

                            <td>
                                <a href="user_edit.php?id=<?= $u['id_user'] ?>" 
                                   class="btn btn-info btn-sm text-white">✎ Edit</a>

                                <a href="user_delete.php?id=<?= $u['id_user'] ?>" 
                                   onclick="return confirm('Hapus user ini?')"
                                   class="btn btn-danger btn-sm">🗑 Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (count($data) == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada user.</td>
                        </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
