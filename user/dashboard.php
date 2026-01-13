<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'None'
]);

session_start();

if (empty($_SESSION['role']) || $_SESSION['role'] !== 'user' || empty($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

// PAKAI KONEKSI MYSQLI YANG SUDAH BENER
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

// Total booking
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE id_user='$id_user'");
$totalBooking = mysqli_fetch_assoc($q)['total'];

// Active booking (menunggu)
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking 
                          WHERE id_user='$id_user' AND status='menunggu'");
$activeBooking = mysqli_fetch_assoc($q)['total'];

// Riwayat booking lengkap
$q = mysqli_query($conn, "
    SELECT b.*, k.nama_kamar 
    FROM booking b
    JOIN kamar k ON b.id_kamar = k.id_kamar
    WHERE b.id_user = '$id_user'
    ORDER BY b.id_booking DESC
");

$bookings = [];
while ($row = mysqli_fetch_assoc($q)) {
    $bookings[] = $row;
}
?>

<?php include '../includes/header-dash.php'; ?>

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
                <a href="history.php" class="d-block mb-3 text-white text-decoration-none">📘 Booking History</a>
                <a href="../rooms.php" class="d-block mb-3 text-white text-decoration-none">🛏 Pesan Kamar</a>
                <a href="profile.php" class="d-block mb-3 text-white text-decoration-none">👤 Profil</a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">
            <h2 class="fw-bold mb-4">Halo, <?php echo $_SESSION['nama']; ?> 👋</h2>

            <div class="row g-4">

                <!-- Total Booking -->
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="fw-semibold">Total Booking</h5>
                            <h2 class="fw-bold"><?php echo $totalBooking; ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Active Booking -->
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="fw-semibold">Menunggu Konfirmasi</h5>
                            <h2 class="fw-bold text-warning"><?php echo $activeBooking; ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Book Now -->
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="fw-semibold mb-3">Pesan Kamar</h5>
                            <a href="../rooms.php" class="btn btn-dark rounded-pill px-4">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Riwayat Booking -->
            <div class="mt-5">
                <h4 class="fw-bold mb-3">Riwayat Booking Kamu</h4>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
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
                                <tr>
                                    <td><?php echo $b['id_booking']; ?></td>
                                    <td><?php echo $b['nama_kamar']; ?></td>
                                    <td><?php echo $b['tanggal_masuk']; ?></td>
                                    <td><?php echo $b['tanggal_keluar']; ?></td>
                                    <td>Rp <?php echo number_format($b['total_harga'],0,',','.'); ?></td>
                                    <td>
                                        <?php if ($b['status'] == 'menunggu'): ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        <?php elseif ($b['status'] == 'diterima'): ?>
                                            <span class="badge bg-success">Diterima</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (count($bookings) === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada booking.</td>
                                </tr>
                            <?php endif; ?>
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
