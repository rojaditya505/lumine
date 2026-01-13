<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

$allowed = ['menunggu', 'diterima', 'ditolak'];

if (!$id || !in_array($status, $allowed)) {
    die("Status tidak valid.");
}

// UPDATE status booking
$sql = "UPDATE booking SET status='$status' WHERE id_booking='$id'";
mysqli_query($conn, $sql);

header("Location: booking_list.php?msg=Status diupdate");
exit;
