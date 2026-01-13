<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit; 
}

include '../includes/header-dash.php';
include '../config/koneksi.php'; // koneksi mysqli

// Ambil ID kamar
$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID kamar tidak ditemukan.");
}

// Ambil data kamar
$q = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar='$id'");
$kamar = mysqli_fetch_assoc($q);

if (!$kamar) {
    die("Data kamar tidak ditemukan.");
}

// Update data kamar
if (isset($_POST['update'])) {

    $nama_kamar = mysqli_real_escape_string($conn, $_POST['nama_kamar']);
    $fasilitas  = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    $harga      = mysqli_real_escape_string($conn, $_POST['harga']);

    // gambar default = gambar lama
    $gambar_baru = $kamar['gambar'];

    // Jika upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {

        $target_dir = "../assets/img/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar_baru = $file_name;
        }
    }

    // Update kamar
    $sql = "
        UPDATE kamar SET 
            nama_kamar='$nama_kamar',
            fasilitas='$fasilitas',
            harga='$harga',
            gambar='$gambar_baru'
        WHERE id_kamar='$id'
    ";

    mysqli_query($conn, $sql);

    header("Location: rooms_list.php?msg=Kamar berhasil diedit");
    exit;
}
?>


<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold text-warning">Edit Kamar</span>
        <a href="rooms_list.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Kamar #<?= $id ?></h5>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <!-- Nama kamar -->
                <div class="mb-3">
                    <label class="form-label">Nama Kamar</label>
                    <input type="text" name="nama_kamar" class="form-control" 
                        value="<?= htmlspecialchars($kamar['nama_kamar']) ?>" required>
                </div>

                <!-- Fasilitas -->
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3" required><?= htmlspecialchars($kamar['fasilitas']) ?></textarea>
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label class="form-label">Harga per Malam (Rp)</label>
                    <input type="number" name="harga" class="form-control" 
                        value="<?= $kamar['harga'] ?>" required>
                </div>

                <!-- Gambar -->
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar" class="form-control">

                    <?php if ($kamar['gambar']): ?>
                        <p class="mt-2 fw-semibold">Gambar saat ini:</p>
                        <img src="../assets/img/<?= $kamar['gambar'] ?>" 
                            width="200" class="rounded shadow-sm">
                    <?php endif; ?>
                </div>

                <button type="submit" name="update" class="btn btn-primary w-100">
                    Simpan Perubahan
                </button>

            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
