<?php include 'includes/header.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <!-- Navbar -->
    <?php include 'includes/navbar-landing.php'; ?>

    <!-- Header Section -->
    <section class="text-white d-flex align-items-center"
        style="background: url('assets/img/lobby-luxury.jpg') center/cover no-repeat; height: 60vh; position: relative;">
        
        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.55);"></div>

        <div class="container position-relative text-center" style="z-index: 2;">
            <h1 class="fw-bold" style="color: #F5DEB3;">About Lumine Hotel</h1>
            <p class="mt-3 text-light" style="max-width: 600px; margin: auto;">
                Elegance, comfort, and hospitality — redefining your stay experience.
            </p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5" style="background-color: #F9F9F9;">
        <div class="container">

            <!-- Hotel Description -->
            <div class="text-center mb-5">
                <h2 class="fw-semibold" style="color: #2F3E46;">Our Story</h2>
                <p class="text-muted mt-3" style="max-width: 700px; margin: auto;">
                    Lumine Hotel was established with a vision to bring modern luxury and exceptional comfort 
                    to the heart of the city. With elegant design, refined hospitality, and a serene atmosphere,
                    we provide every guest with a memorable and meaningful stay.
                </p>
            </div>

            <div class="row g-4">

                <!-- Vision -->
                <div class="col-md-6">
                    <div class="p-4 h-100 rounded-3 shadow-sm bg-white">
                        <h4 class="fw-bold mb-3" style="color: #2F3E46;">Vision</h4>
                        <p class="text-muted">
                            To become a leading luxury hotel that delivers exceptional comfort, 
                            outstanding service, and an elegant experience for every guest.
                        </p>
                    </div>
                </div>

                <!-- Mission -->
                <div class="col-md-6">
                    <div class="p-4 h-100 rounded-3 shadow-sm bg-white">
                        <h4 class="fw-bold mb-3" style="color: #2F3E46;">Mission</h4>
                        <ul class="text-muted mb-0">
                            <li>Provide warm, professional, and personalized service.</li>
                            <li>Create a safe, clean, and comfortable environment.</li>
                            <li>Offer modern facilities that meet guest expectations.</li>
                            <li>Deliver excellence through quality, innovation, and care.</li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Core Values -->
            <div class="mt-5">
                <h3 class="text-center fw-bold mb-4" style="color: #2F3E46;">Our Core Values</h3>
                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="p-4 bg-white rounded-3 shadow-sm h-100 text-center">
                            <h5 class="fw-semibold" style="color: #2F3E46;">Hospitality</h5>
                            <p class="text-muted">A warm, heartfelt approach to serving every guest.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-4 bg-white rounded-3 shadow-sm h-100 text-center">
                            <h5 class="fw-semibold" style="color: #2F3E46;">Excellence</h5>
                            <p class="text-muted">Commitment to high standards in every detail.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-4 bg-white rounded-3 shadow-sm h-100 text-center">
                            <h5 class="fw-semibold" style="color: #2F3E46;">Elegance</h5>
                            <p class="text-muted">Delivering a luxurious yet comforting experience.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

</body>
</html>
