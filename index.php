<?php include 'includes/header.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <?php include 'includes/navbar-landing.php'; ?>

    <!-- HERO -->
    <section class="hero-section"
        style="background: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)),
                url('assets/img/hotel-luxury.jpg') center/cover no-repeat;
               height: 100vh;">
        <div class="container h-100 d-flex flex-column justify-content-center">
            <h1 class="fw-bold display-3 mb-3" style="color:#F5DEB3; text-shadow:0 3px 8px rgba(0,0,0,0.6);">
                The Essence of Elegance
            </h1>
            <p class="fs-5 text-light mb-4" style="max-width: 530px;">
                Discover a world where sophistication meets serenity — welcome to Lumine Hotel.
            </p>
            <a href="rooms.php"
               class="btn btn-outline-light btn-lg rounded-pill px-5 fw-semibold shadow"
               style="backdrop-filter: blur(4px);">
               Explore Rooms
            </a>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="py-5 bg-light">
        <div class="container text-center">

            <h2 class="fw-bold mb-3" style="color:#2F3E46;">Welcome to Lumine Hotel</h2>
            <p class="text-muted mb-5" style="max-width:650px; margin:auto;">
                Nestled in the city’s finest district, Lumine Hotel embodies timeless elegance,
                comfort, and personalized service for a truly unforgettable stay.
            </p>

            <div class="row g-4">

                <?php 
                $features = [
                    ["room-suite.jpeg", "Luxury Rooms", "Designed with modern elegance, perfect for business or leisure stays."],
                    ["pool.jpeg", "Infinity Pool", "Enjoy tranquil moments with panoramic rooftop views."],
                    ["resto.jpeg", "Fine Dining", "Indulge in exquisite culinary experiences crafted by top chefs."]
                ];

                foreach ($features as $f): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow rounded-4 h-100" 
                         style="transition:0.3s; overflow:hidden;">
                        <img src="assets/img/<?= $f[0] ?>" 
                             class="card-img-top" 
                             style="height:230px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="fw-semibold" style="color:#2F3E46;"><?= $f[1] ?></h5>
                            <p class="text-muted"><?= $f[2] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section class="py-5 text-white text-center"
        style="background: linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
                url('assets/img/lobby-luxury.jpg') center/cover no-repeat;">
        <div class="container">
            <h2 class="fw-bold mb-3" style="color:#F5DEB3;">Experience True Luxury</h2>
            <p class="mx-auto mb-4" style="max-width:620px;">
                From elegant suites to world-class amenities, Lumine Hotel redefines comfort and sophistication.
            </p>
            <a href="about.php"
               class="btn btn-outline-light rounded-pill px-4 fw-semibold shadow"
               style="backdrop-filter:blur(4px);">
               Learn More
            </a>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5 text-center" style="background-color:#2F3E46;">
        <div class="container">
            <h2 class="fw-bold mb-3" style="color:#F5DEB3;">Your Journey to Elegance Begins Here</h2>
            <p class="text-light mb-4">Reserve your stay and immerse yourself in sophistication and comfort.</p>
            <a href="booking.php" class="btn btn-light btn-lg rounded-pill px-5 shadow">
                Reserve Now
            </a>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
