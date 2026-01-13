<?php
session_start();
$nama = $_SESSION['username'] ?? 'Guest';
$role = $_SESSION['role'] ?? 'guest';
?>

<nav class="navbar navbar-expand-lg navbar-dark" 
     style="background-color: #2F3E46; padding: 15px 0;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php" 
           style="color: #F5DEB3; font-size: 1.5rem;">
            Lumine Hotel
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav align-items-center">

                <li class="nav-item">
                    <a class="nav-link mx-2" href="index.php" style="color: #F9F9F9;">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link mx-2" href="rooms.php" style="color: #F9F9F9;">Rooms</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link mx-2" href="about.php" style="color: #F9F9F9;">About</a>
                </li>

                <!-- USER DROPDOWN -->
                <li class="nav-item dropdown ms-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" 
                       id="userDropdown" role="button" data-bs-toggle="dropdown">

                        <img src="assets/img/imgs.png" alt="avatar"
                             style="width:35px; height:35px; border-radius:50%; margin-right:10px;">
                        
                        <div class="d-flex flex-column" style="line-height:1;">
                            <span class="fw-bold" style="color:#fff;"><?php echo $nama; ?></span>
                            <small style="color:#ddd;"><?php echo $role; ?></small>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if ($role === 'guest'): ?>
                            <li><a class="dropdown-item" href="login.php">Login</a></li>
                            <li><a class="dropdown-item" href="register.php">Register</a></li>

                        <?php else: ?>
                            <?php if ($role === 'admin'): ?>
                                <li><a class="dropdown-item" href="admin/dashboard.php">My Dashboard</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="user/dashboard.php">My Dashboard</a></li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        <?php endif; ?>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
