<?php
session_start();
include 'config/koneksi.php'; // pastiin ini file koneksi lu

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'register') {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Tambahan opsional kalau mau no hp & alamat di form:
    $no_hp    = $_POST['no_hp'] ?? '';
    $alamat   = $_POST['alamat'] ?? '';

    // Validasi password
    if ($password !== $confirm) {
        header("Location: register.php?error=Password tidak sama!");
        exit;
    }

    // Cek email sudah terpakai atau belum
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: register.php?error=Email sudah terdaftar!");
        exit;
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert
    $query = "INSERT INTO user (nama, email, password, no_hp, alamat, role)
              VALUES ('$nama', '$email', '$hashed', '$no_hp', '$alamat', 'user')";

    if (mysqli_query($conn, $query)) {
        header("Location: login.php?success=Registrasi berhasil, silakan login!");
        exit;
    } else {
        header("Location: register.php?error=Gagal melakukan registrasi!");
        exit;
    }

} else {
    header("Location: register.php");
    exit;
}
?>
