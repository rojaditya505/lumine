<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_booking = $_POST['id_booking'];

// handle upload bukti
$folder = "../uploads/";
$nama_file = time() . "_" . $_FILES['bukti']['name'];
$path = $folder . $nama_file;

move_uploaded_file($_FILES['bukti']['tmp_name'], $path);

// insert ke tabel pembayaran
$q = "
INSERT INTO pembayaran (id_booking, metode, bukti, status, tanggal_bayar)
VALUES ('$id_booking', 'transfer bank', '$nama_file', 'pending', NOW())
";

if (mysqli_query($conn, $q)) {

    // update status booking jadi "proses validasi"
    mysqli_query($conn, "
        UPDATE booking SET status = 'menunggu'
        WHERE id_booking = '$id_booking'
    ");

    header("Location: dashboard.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
