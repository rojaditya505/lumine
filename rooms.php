<?php 

include 'includes/header.php';
include 'config/koneksi.php'; 
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<?php include 'includes/navbar-landing.php'; ?>

<!-- Hero Section -->
<section style="background: url('assets/img/suite-banner.jpg') center/cover no-repeat; height: 60vh; position: relative;">
    <div style="background: rgba(0,0,0,0.6); position: absolute; inset: 0;"></div>

    <div class="container d-flex flex-column justify-content-center text-white" 
         style="height: 100%; position: relative; z-index: 2;">
        <h1 class="fw-bold display-4" style="color: #F5DEB3;">Our Rooms</h1>
        <p class="fs-5">Elegantly designed for exceptional comfort.</p>
    </div>
</section>

<!-- Section Rooms -->
<section class="py-5" style="background-color: #F9F9F9;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #2F3E46;">Choose Your Perfect Stay</h2>
            <p class="text-muted" style="max-width: 650px; margin: auto;">
                Explore a variety of room selections tailored for your comfort.
            </p>
        </div>

        <div class="row g-4">

            <?php
            $query = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar DESC");
            while ($room = mysqli_fetch_assoc($query)) :
            ?>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 position-relative">

                    <!-- BADGE STATUS -->
                    <div class="position-absolute top-0 start-0 m-2">
                        <?php if ($room['status'] == 'tersedia') : ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php else : ?>
                            <span class="badge bg-danger">Terisi</span>
                        <?php endif; ?>
                    </div>

                    <!-- Gambar kamar -->
                    <img src="<?php echo $room['gambar']; ?>" 
                         class="card-img-top" 
                         style="height:250px; object-fit:cover;" 
                         alt="<?php echo $room['nama_kamar']; ?>">

                    <div class="card-body">
                        <h4 class="fw-semibold" style="color: #2F3E46;"><?php echo $room['nama_kamar']; ?></h4>

                        <p class="text-muted mb-2">
                            <strong>Tipe:</strong> <?= $room['tipe']; ?>
                        </p>

                        <p class="text-muted"> 
                            <?= substr($room['fasilitas'], 0, 90); ?>...
                        </p>

                        <p class="fw-bold mb-3" style="color: #2F3E46;">
                            Rp <?= number_format($room['harga'], 0, ',', '.'); ?> / night
                        </p>

                        <!-- Tombol booking -->
                        <?php if ($room['status'] == 'tersedia') : ?>

                            <?php if (isset($_SESSION['id_user'])): ?>
                                <!-- USER SUDAH LOGIN -->
                                <a href="booking.php?id_kamar=<?= $room['id_kamar']; ?>" 
                                   class="btn btn-outline-dark rounded-pill px-4"
                                   style="border-color: #F5DEB3; color: #2F3E46;">
                                    Book Now
                                </a>

                            <?php else: ?>
                                <!-- USER BELUM LOGIN -->
                                <a href="login.php?redirect=booking.php&id_kamar=<?= $room['id_kamar']; ?>" 
                                   class="btn btn-outline-dark rounded-pill px-4"
                                   style="border-color: #F5DEB3; color: #2F3E46;">
                                    Login to Book
                                </a>
                            <?php endif; ?>

                        <?php else : ?>
                            <button class="btn btn-secondary rounded-pill px-4" disabled>
                                Sudah Terisi
                            </button>
                        <?php endif; ?>

                    </div>

                </div>
            </div>

            <?php endwhile; ?>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
