<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

// koneksi database yg bener
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

// Ambil data user
$q = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($q);

// Notifikasi
$notif = "";

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    mysqli_query($conn, "UPDATE user 
                         SET nama='$nama', email='$email' 
                         WHERE id_user='$id_user'");

    // Update session nama
    $_SESSION['nama'] = $nama;

    $notif = "<div class='alert alert-success'>Profil berhasil diupdate!</div>";

    // Refresh data user
    $q = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
    $user = mysqli_fetch_assoc($q);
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
                <a href="history.php" class="d-block mb-3 text-white text-decoration-none">📘 Booking History</a>
                <a href="../rooms.php" class="d-block mb-3 text-white text-decoration-none">🛏 Pesan Kamar</a>
                <a href="profile.php" class="d-block mb-3 text-white text-decoration-none fw-bold text-warning">👤 Profil</a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">

            <h2 class="fw-bold mb-4">Profil Kamu</h2>

            <?php echo $notif; ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="fw-semibold mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $user['nama']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold mb-1">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                        </div>

                        <button type="submit" class="btn btn-dark rounded-pill px-4">Update Profil</button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
