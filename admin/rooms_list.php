<?php 
session_start();

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/header-dash.php';
include '../config/koneksi.php'; // koneksi mysqli

// Ambil semua data kamar
$q = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar DESC");

$data = [];
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
}
?>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand fw-bold text-warning">Lumine Admin Panel</span>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Kelola Kamar</h2>
                <a href="rooms_add.php" class="btn btn-dark" style="border:2px solid #F5DEB3;">+ Tambah Kamar</a>
            </div>

            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Kamar</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($data as $k): ?>
                        <tr>
                            <td><?= $k['id_kamar'] ?></td>

                            <td>
                                <?php if ($k['gambar']): ?>
                                    <img src="../<?= $k['gambar'] ?>" width="80" class="rounded">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>

                            <td><?= $k['nama_kamar'] ?></td>
                            <td><?= $k['tipe'] ?></td>
                            <td>Rp <?= number_format($k['harga'],0,',','.') ?></td>
                            <td><?= nl2br($k['fasilitas']) ?></td>

                            <td>
                                <?php if ($k['status'] == 'tersedia'): ?>
                                    <span class="badge bg-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Terisi</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="rooms_edit.php?id=<?= $k['id_kamar'] ?>" class="btn btn-primary btn-sm mb-1">Edit</a>

                                <a href="rooms_delete.php?id=<?= $k['id_kamar'] ?>"
                                   onclick="return confirm('Yakin ingin hapus kamar ini?')"
                                   class="btn btn-danger btn-sm mb-1">
                                    Hapus
                                </a>

                                <a href="rooms_reset.php?id_kamar=<?= $k['id_kamar'] ?>"
                                   onclick="return confirm('Reset status kamar ini menjadi tersedia?')"
                                   class="btn btn-warning btn-sm">
                                    Reset Status
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (count($data) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Belum ada kamar.</td>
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
