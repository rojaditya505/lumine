<?php 
session_start();

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// koneksi database
include '../config/koneksi.php';

// Ambil semua data booking
$sql = "
    SELECT b.*, u.nama AS nama_user, k.nama_kamar
    FROM booking b
    JOIN user u ON b.id_user = u.id_user
    JOIN kamar k ON b.id_kamar = k.id_kamar
    ORDER BY b.id_booking DESC
";
$q = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
}

// ==============================
// ★ AUTO RESET STATUS KAMAR ★
// ==============================

$today = date("Y-m-d");

// Ambil booking yg checkout < hari ini DAN status diterima
$resetQuery = mysqli_query($conn, "
    SELECT id_kamar FROM booking
    WHERE tanggal_keluar < '$today'
      AND status = 'diterima'
");

while ($r = mysqli_fetch_assoc($resetQuery)) {
    $id_kamar = $r['id_kamar'];

    // update status kamar menjadi tersedia
    mysqli_query($conn, "
        UPDATE kamar SET status='tersedia'
        WHERE id_kamar='$id_kamar'
    ");
}

// ubah booking yg lewat checkout menjadi selesai
mysqli_query($conn, "
    UPDATE booking 
    SET status='selesai'
    WHERE tanggal_keluar < '$today'
      AND status='diterima'
");

include '../includes/header-dash.php';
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

            <h2 class="fw-bold mb-4 text-dark">Kelola Booking</h2>

            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($data as $b): ?>
                        <tr class="align-middle text-center">
                            <td><?= $b['id_booking'] ?></td>
                            <td><?= htmlspecialchars($b['nama_user']) ?></td>
                            <td><?= htmlspecialchars($b['nama_kamar']) ?></td>
                            <td><?= $b['tanggal_masuk'] ?></td>
                            <td><?= $b['tanggal_keluar'] ?></td>
                            <td>Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>

                            <td>
                                <?php if ($b['status'] === 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($b['status'] === 'diterima'): ?>
                                    <span class="badge bg-success">Diterima</span>
                                <?php elseif ($b['status'] === 'selesai'): ?>
                                    <span class="badge bg-secondary">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="booking_update.php?id=<?= $b['id_booking'] ?>&status=diterima"
                                   class="btn btn-success btn-sm mb-1">✔ Terima</a>

                                <a href="booking_update.php?id=<?= $b['id_booking'] ?>&status=ditolak"
                                   class="btn btn-warning btn-sm mb-1">✖ Tolak</a>

                                <a href="booking_delete.php?id=<?= $b['id_booking'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus booking ini?')">🗑 Hapus</a>

                                <a href="booking_edit.php?id=<?= $b['id_booking'] ?>" 
                                   class="btn btn-info btn-sm mb-1 text-white">✎ Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (count($data) === 0): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data booking.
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
