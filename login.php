<?php
session_start();
include 'config/koneksi.php';

// PROSES LOGIN DI SINI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'login') {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // cek user berdasarkan email
    $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {

        // verifikasi password
        if (password_verify($password, $data['password'])) {
            // set session
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['email']   = $data['email'];
            $_SESSION['role']    = $data['role'];

            // redirect sesuai role
            if ($data['role'] === 'admin') {
                header("Location: admin/dashboard.php");
                exit;
            } else {
                header("Location: user/dashboard.php");
                exit;
            }

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<?php include 'includes/header.php'; ?>
<body style="background-color:#F9F9F9;">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="p-5 shadow rounded" style="background:white; max-width:420px; width:100%;">

        <h3 class="fw-bold text-center mb-4" style="color:#2F3E46;">Login to Lumine</h3>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">

            <input type="hidden" name="action" value="login">

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn w-100 py-2 rounded-pill text-white fw-semibold" 
                    style="background-color:#2F3E46; border:2px solid #F5DEB3;">
                Login
            </button>

            <p class="mt-3 text-center">
                Belum punya akun? <a href="register.php" style="color:#2F3E46; font-weight:600;">Register</a>
            </p>

        </form>
    </div>
</div>

</body>
</html>
