<?php 
session_start();

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/header-dash.php';

// koneksi database pakai mysqli
include '../config/koneksi.php';

// Count data
$countBooking  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM booking"))[0];
$countRooms    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kamar"))[0];
$countUsers    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM user"))[0];
$countPending  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM booking WHERE status='menunggu'"))[0];

// Recent bookings
$recent = mysqli_query($conn, "
    SELECT b.*, u.nama AS nama_user, k.nama_kamar
    FROM booking b
    JOIN user u ON b.id_user = u.id_user
    JOIN kamar k ON b.id_kamar = k.id_kamar
    ORDER BY b.id_booking DESC
    LIMIT 5
");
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

            <h2 class="fw-bold mb-4 text-dark">Admin Dashboard</h2>

            <!-- CARDS -->
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="card shadow-sm text-center">
                        <div class="card-body">
                            <h6 class="fw-semibold">Total Booking</h6>
                            <h2 class="fw-bold"><?= $countBooking ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm text-center">
                        <div class="card-body">
                            <h6 class="fw-semibold">Pending</h6>
                            <h2 class="fw-bold text-warning"><?= $countPending ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm text-center">
                        <div class="card-body">
                            <h6 class="fw-semibold">Kamar</h6>
                            <h2 class="fw-bold"><?= $countRooms ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm text-center">
                        <div class="card-body">
                            <h6 class="fw-semibold">Users</h6>
                            <h2 class="fw-bold"><?= $countUsers ?></h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RECENT BOOKINGS -->
            <div class="mt-5">
                <h4 class="fw-bold mb-3 text-dark">Recent Bookings</h4>

                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                                <tr>
                                    <td><?= $row['id_booking'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_user']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_kamar']) ?></td>
                                    <td><?= $row['tanggal_masuk'] ?></td>
                                    <td><?= $row['tanggal_keluar'] ?></td>
                                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>

                                    <td>
                                        <?php if ($row['status'] == 'menunggu'): ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        <?php elseif ($row['status'] == 'diterima'): ?>
                                            <span class="badge bg-success">Diterima</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="booking_edit.php?id=<?= $row['id_booking'] ?>" class="btn btn-primary btn-sm">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
