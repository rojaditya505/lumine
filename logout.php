<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Balikin ke halaman login
header("Location: index.php");
exit;
?>
