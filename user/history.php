<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

// pake koneksi mysqli
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

// Ambil booking + status pembayaran
$sql = "
    SELECT 
        b.*, 
        k.nama_kamar,
        COALESCE(p.status, b.status) AS status_final
    FROM booking b
    JOIN kamar k ON b.id_kamar = k.id_kamar
    LEFT JOIN pembayaran p ON p.id_booking = b.id_booking
    WHERE b.id_user = '$id_user'
    ORDER BY b.id_booking DESC
";

$q = mysqli_query($conn, $sql);
$bookings = [];
while ($row = mysqli_fetch_assoc($q)) {
    $bookings[] = $row;
}

include '../includes/header-dash.php';
?>


<body class="bg-light">

<nav class="navbar navbar-dark bg-dark py-2">
    <div class="container">
        <span class="navbar-brand fw-bold">Lumine User Dashboard</span>
        <a href="../logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 bg-dark text-white min-vh-100 py-4">
            <div class="px-3">
                <h5 class="fw-bold mb-4">Menu</h5>

                <a href="dashboard.php" class="d-block mb-3 text-white text-decoration-none">🏠 Dashboard</a>
                <a href="history.php" class="d-block mb-3 text-white text-decoration-none fw-bold text-warning">📘 Booking History</a>
                <a href="../rooms.php" class="d-block mb-3 text-white text-decoration-none">🛏 Pesan Kamar</a>
                <a href="profile.php" class="d-block mb-3 text-white text-decoration-none">👤 Profil</a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">
            <h2 class="fw-bold mb-4">Riwayat Booking Kamu 📘</h2>

            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Kamar</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($bookings as $b): ?>

                                    <?php 
                                        // Status final
                                        $status = trim($b['status_final']);
                                    ?>

                                    <tr>
                                        <td><?= $b['id_booking']; ?></td>
                                        <td><?= $b['nama_kamar']; ?></td>
                                        <td><?= $b['tanggal_masuk']; ?></td>
                                        <td><?= $b['tanggal_keluar']; ?></td>
                                        <td>Rp <?= number_format($b['total_harga'],0,',','.'); ?></td>

                                        <td>
                                            <?php if ($status === 'menunggu'): ?>
                                                <span class="badge bg-warning text-dark">Menunggu</span>

                                            <?php elseif ($status === 'diterima'): ?>
                                                <span class="badge bg-success">Diterima</span>

                                            <?php elseif ($status === 'ditolak'): ?>
                                                <span class="badge bg-danger">Ditolak</span>

                                            <?php else: ?>
                                                <span class="badge bg-secondary">Tidak diketahui</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                                <?php if (count($bookings) === 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            Belum ada riwayat booking.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
