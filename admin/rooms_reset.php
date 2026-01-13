<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id_kamar'])) {
    die("ID kamar tidak ditemukan!");
}

$id = $_GET['id_kamar'];

// Reset status kamar
mysqli_query($conn, "UPDATE kamar SET status='tersedia' WHERE id_kamar='$id'");

header("Location: rooms_list.php?msg=reset_success");
exit;
?>
