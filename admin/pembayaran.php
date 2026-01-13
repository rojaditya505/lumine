<?php 
session_start();

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/header-dash.php';

// Koneksi mysqli
include '../config/koneksi.php';

// Ambil semua data pembayaran + join booking, user, kamar
$sql = "
    SELECT 
        p.*, 
        b.tanggal_masuk, 
        b.tanggal_keluar,
        b.total_harga,
        u.nama AS nama_user,
        k.nama_kamar
    FROM pembayaran p
    JOIN booking b ON p.id_booking = b.id_booking
    JOIN user u ON b.id_user = u.id_user
    JOIN kamar k ON b.id_kamar = k.id_kamar
    ORDER BY p.id_pembayaran DESC
";

$q = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
}
?>

<body class="bg-light">

<!-- NAVBAR ADMIN -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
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

            <h2 class="fw-bold mb-4 text-dark">Kelola Pembayaran</h2>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <?= htmlspecialchars($_GET['msg']) ?> berhasil!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Kamar</th>
                            <th>Total Harga</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($data as $p): ?>
                        <tr class="text-center align-middle">

                            <td><?= $p['id_pembayaran'] ?></td>
                            <td><?= htmlspecialchars($p['nama_user']) ?></td>
                            <td><?= htmlspecialchars($p['nama_kamar']) ?></td>
                            <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                            <td><?= ucfirst($p['metode']) ?></td>

                            <!-- STATUS -->
                            <td>
                                <?php if ($p['status'] === 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($p['status'] === 'valid'): ?>
                                    <span class="badge bg-success">Valid</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Invalid</span>
                                <?php endif; ?>
                            </td>

                            <!-- BUKTI -->
                            <td>
                                <a href="../uploads/<?= $p['bukti'] ?>" target="_blank" 
                                   class="btn btn-info btn-sm text-white">
                                   Lihat Bukti
                                </a>
                            </td>

                            <!-- AKSI -->
                            <td>
                                <a href="pembayaran_update.php?id=<?= $p['id_pembayaran'] ?>&status=valid"
                                   class="btn btn-success btn-sm mb-1">✔ Valid</a>

                                <a href="pembayaran_update.php?id=<?= $p['id_pembayaran'] ?>&status=invalid"
                                   class="btn btn-warning btn-sm mb-1">✖ Invalid</a>
                            </td>

                        </tr>
                        <?php endforeach; ?>

                        <?php if (count($data) === 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada pembayaran.
                            </td>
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
