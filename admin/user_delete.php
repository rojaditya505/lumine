<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php'; // koneksi mysqli

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID tidak ditemukan.");
}

// Hapus user
mysqli_query($conn, "DELETE FROM user WHERE id_user='$id'");

header("Location: user_list.php?msg=User dihapus");
exit;
