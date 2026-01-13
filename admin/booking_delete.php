<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// koneksi database bener
include '../config/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID tidak ditemukan.");
}

// hapus booking
$sql = "DELETE FROM booking WHERE id_booking='$id'";
mysqli_query($conn, $sql);

// redirect
header("Location: booking_list.php?msg=Booking dihapus");
exit;
