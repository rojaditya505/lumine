<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// koneksi database
include '../config/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID booking tidak ditemukan.");
}

// ambil data booking
$q = mysqli_query($conn, "SELECT * FROM booking WHERE id_booking='$id'");
$booking = mysqli_fetch_assoc($q);

if (!$booking) {
    die("Data booking tidak ditemukan.");
}

// ambil daftar kamar
$q2 = mysqli_query($conn, "SELECT * FROM kamar");
$kamar = [];
while ($row = mysqli_fetch_assoc($q2)) {
    $kamar[] = $row;
}

// update booking
if (isset($_POST['update'])) {

    $id_kamar = $_POST['id_kamar'];
    $tanggal_masuk  = $_POST['tanggal_masuk'];
    $tanggal_keluar = $_POST['tanggal_keluar'];

    // ambil harga kamar
    $qh = mysqli_query($conn, "SELECT harga FROM kamar WHERE id_kamar='$id_kamar'");
    $harga_permalam = mysqli_fetch_assoc($qh)['harga'];

    // hitung malam
    $start = new DateTime($tanggal_masuk);
    $end   = new DateTime($tanggal_keluar);
    $malam = $start->diff($end)->days;

    if ($malam <= 0) $malam = 1;

    $total_harga = $malam * $harga_permalam;

    // update data booking
    mysqli_query($conn, "
        UPDATE booking 
        SET 
            id_kamar='$id_kamar',
            tanggal_masuk='$tanggal_masuk',
            tanggal_keluar='$tanggal_keluar',
            total_harga='$total_harga'
        WHERE id_booking='$id'
    ");

    header("Location: booking_list.php?msg=Booking berhasil diedit");
    exit;
}

include '../includes/header-dash.php';
?>


<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold text-warning">Edit Booking</span>
        <a href="booking_list.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Booking #<?= $id ?></h5>
        </div>

        <div class="card-body">
            <form method="POST">

                <!-- Kamar -->
                <div class="mb-3">
                    <label class="form-label">Pilih Kamar</label>
                    <select name="id_kamar" class="form-select" required>
                        <?php foreach ($kamar as $k): ?>
                            <option value="<?= $k['id_kamar'] ?>"
                                <?= ($k['id_kamar'] == $booking['id_kamar']) ? 'selected' : '' ?>>
                                <?= $k['nama_kamar'] ?> - Rp <?= number_format($k['harga'],0,',','.') ?>/malam
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Check-in -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Check-in</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= $booking['tanggal_masuk'] ?>" required>
                </div>

                <!-- Check-out -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Check-out</label>
                    <input type="date" name="tanggal_keluar" class="form-control" value="<?= $booking['tanggal_keluar'] ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-primary w-100">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
