<?php
session_start();
include '../config/koneksi.php';

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Cek apakah ada id_kamar yang dikirim
if (!isset($_GET['id'])) {
    header("Location: rooms.php?msg=ID kamar tidak ditemukan");
    exit;
}

$id = $_GET['id'];

// --- OPSIONAL: Ambil data kamar untuk hapus foto kalau ada ---
$q = mysqli_query($conn, "SELECT gambar FROM kamar WHERE id_kamar = '$id'");
$data = mysqli_fetch_assoc($q);

if ($data && !empty($data['gambar'])) {
    $file_path = "../uploads/" . $data['gambar'];
    if (file_exists($file_path)) {
        unlink($file_path); // hapus file foto
    }
}

// --- Hapus kamar dari database ---
$delete = mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar = '$id'");

if ($delete) {
    header("Location: rooms_list.php?msg=Kamar berhasil dihapus");
    exit;
} else {
    echo "Gagal menghapus kamar: " . mysqli_error($conn);
}
?>