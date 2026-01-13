<?php include 'includes/header.php'; ?>
<body style="background-color:#F9F9F9;">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="p-5 shadow rounded" style="background:white; max-width:450px; width:100%;">

        <h3 class="fw-bold text-center mb-4" style="color:#2F3E46;">Create an Account</h3>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo $_GET['error']; ?></div>
        <?php endif; ?>

        <form action="process_auth.php" method="POST">

            <input type="hidden" name="action" value="register">

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required minlength="6">
            </div>

            <button class="btn w-100 py-2 rounded-pill text-white fw-semibold" 
                    style="background-color:#2F3E46; border:2px solid #F5DEB3;">
                Register
            </button>

            <p class="mt-3 text-center">
                Sudah punya akun? <a href="login.php" style="color:#2F3E46; font-weight:600;">Login</a>
            </p>

        </form>
    </div>
</div>

</body>
</html>
