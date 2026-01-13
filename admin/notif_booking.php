<?php
include '../config/koneksi.php'; // pakai koneksi mysqli yang bener

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking WHERE status='menunggu'");
$data = mysqli_fetch_assoc($q);

echo $data['total'];
?>