<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php'; // koneksi mysqli

$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

if (!$id || !$status) {
    die("Data tidak valid.");
}

// update status pembayaran
$sql = "UPDATE pembayaran SET status='$status' WHERE id_pembayaran='$id'";
mysqli_query($conn, $sql);

header("Location: pembayaran.php?msg=Status pembayaran diupdate");
exit;
