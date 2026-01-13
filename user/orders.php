<?php 
include 'includes/header.php';
include 'config/koneksi.php'; // koneksi database
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<?php include 'includes/navbar-landing.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold">Daftar Kamar</h2>

    <div class="row g-4">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM kamar");
        while ($row = mysqli_fetch_assoc($query)) :
        ?>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">

                <img src="uploads/kamar/<?php echo $row['foto_kamar']; ?>" 
                     class="card-img-top" 
                     alt="<?php echo $row['nama_kamar']; ?>">

                <div class="card-body">
                    <h5 class="card-title fw-semibold">
                        <?= $row['nama_kamar']; ?>
                    </h5>

                    <p class="text-muted small">
                        <?= substr($row['deskripsi'], 0, 100); ?>...
                    </p>

                    <p class="fw-bold" style="color:#2F3E46;">
                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?> / malam
                    </p>

                    <a href="booking.php?id_kamar=<?= $row['id_kamar']; ?>" 
                       class="btn btn-dark w-100 rounded-pill">
                        Booking
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
