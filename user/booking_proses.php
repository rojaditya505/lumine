<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$id_kamar = $_POST['id_kamar'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$tanggal_keluar = $_POST['tanggal_keluar'];
$total_harga = $_POST['total_harga'];

// Insert booking
$query = "
INSERT INTO booking (id_user, id_kamar, tanggal_masuk, tanggal_keluar, total_harga, status)
VALUES ('$id_user', '$id_kamar', '$tanggal_masuk', '$tanggal_keluar', '$total_harga', 'menunggu')
";

if (mysqli_query($conn, $query)) {

    // *** AMBIL ID BOOKING SEBELUM QUERY LAIN ***
    $id_booking = mysqli_insert_id($conn);

    // UPDATE status kamar
    mysqli_query($conn, "
        UPDATE kamar SET status = 'terisi' 
        WHERE id_kamar = '$id_kamar'
    ");

    // redirect ke pembayaran
    header("Location: pembayaran.php?id_booking=" . $id_booking);
    exit;

} else {
    echo "Error: " . mysqli_error($conn);
    exit;
}
?>
