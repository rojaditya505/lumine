<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit; 
}

include '../includes/header-dash.php';
include '../config/koneksi.php'; // pakai mysqli koneksi bener

// Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama      = mysqli_real_escape_string($conn, $_POST['nama_kamar']);
    $tipe      = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga     = mysqli_real_escape_string($conn, $_POST['harga']);
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    // upload gambar
    $gambarPath = null;

    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);

        $namaFile = "assets/img/" . time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($file['tmp_name'], "../" . $namaFile);

        $gambarPath = $namaFile;
    }

    // Insert kamar
    $sql = "
        INSERT INTO kamar (nama_kamar, tipe, harga, fasilitas, gambar, status)
        VALUES ('$nama', '$tipe', '$harga', '$fasilitas', '$gambarPath', '$status')
    ";

    mysqli_query($conn, $sql);

    header("Location: rooms_list.php?success=1");
    exit;
}
?>


<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold text-warning">Tambah Kamar</span>
    </div>
</nav>

<div class="container py-5" style="max-width:700px;">
    <div class="card shadow">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kamar</label>
                    <input type="text" class="form-control" name="nama_kamar" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipe</label>
                    <input type="text" class="form-control" name="tipe" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" class="form-control" name="harga" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Fasilitas</label>
                    <textarea class="form-control" rows="4" name="fasilitas" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" name="status">
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                    </select>
                </div>

                <button class="btn btn-dark w-100" style="border:2px solid #F5DEB3;">
                    Simpan
                </button>

            </form>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
