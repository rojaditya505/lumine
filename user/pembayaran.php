<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id_booking'])) {
    header("Location: ../dashboard.php");
    exit;
}

$id_booking = $_GET['id_booking'];

// Ambil data booking
$q = mysqli_query($conn, "
    SELECT b.*, k.nama_kamar, k.harga 
    FROM booking b 
    JOIN kamar k ON b.id_kamar = k.id_kamar
    WHERE b.id_booking = '$id_booking'
");

$booking = mysqli_fetch_assoc($q);

?>
<?php include '../includes/header-dash.php'; ?>

<div class="container mt-5" style="max-width:600px;">
    <h3 class="fw-bold text-center mb-4">Pembayaran</h3>

    <div class="card p-4 shadow-sm">

        <p><strong>Nama Kamar:</strong> <?= $booking['nama_kamar'] ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($booking['total_harga'],0,',','.') ?></p>

        <hr>

        <h6 class="fw-semibold mb-3">Metode Pembayaran: Transfer Bank</h6>

        <p><strong>Bank:</strong> BCA</p>
        <p><strong>No. Rekening:</strong> 1234567890</p>
        <p><strong>Atas Nama:</strong> Hotel Lumine</p>

        <form action="pembayaran_proses.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id_booking" value="<?= $id_booking ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Upload Bukti Transfer</label>
                <input type="file" name="bukti" class="form-control" required>
            </div>

            <button class="btn btn-dark w-100 rounded-pill fw-semibold">
                Submit Pembayaran
            </button>

        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
