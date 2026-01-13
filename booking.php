<?php 
include 'includes/header.php';
include 'config/koneksi.php';

if (!isset($_GET['id_kamar'])) {
    header("Location: rooms.php");
    exit;
}

$id_kamar = $_GET['id_kamar'];
$data = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'");
$kamar = mysqli_fetch_assoc($data);

$harga_permalam = $kamar['harga'];
?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<?php include 'includes/navbar-landing.php'; ?>

<div class="container mt-5" style="max-width:700px;">
    <h2 class="fw-bold mb-4 text-center">Form Booking</h2>

    <div class="card shadow-sm border-0 p-4">
        <form action="user/booking_proses.php" method="POST">

            <input type="hidden" name="id_kamar" value="<?= $id_kamar ?>">
            <input type="hidden" id="harga_permalam" value="<?= $harga_permalam ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kamar</label>
                <input type="text" class="form-control" value="<?= $kamar['nama_kamar']; ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga / malam</label>
                <input type="text" class="form-control" value="Rp <?= number_format($harga_permalam,0,',','.'); ?>" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Masuk</label>
                <input 
                    type="date" 
                    id="tanggal_masuk" 
                    name="tanggal_masuk" 
                    class="form-control" 
                    required
                    min="<?= date('Y-m-d') ?>"   
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Keluar</label>
                <input 
                    type="date" 
                    id="tanggal_keluar" 
                    name="tanggal_keluar" 
                    class="form-control" 
                    required
                    min="<?= date('Y-m-d') ?>"  
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Total Harga</label>
                <input type="text" id="total_harga_display" class="form-control" disabled>

                <!-- ini baru dikirim ke server -->
                <input type="hidden" id="total_harga" name="total_harga">
            </div>

            <button class="btn btn-dark w-100 rounded-pill fw-semibold">Submit Booking</button>

        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function hitungTotal() {
    let masuk = document.getElementById("tanggal_masuk").value;
    let keluar = document.getElementById("tanggal_keluar").value;
    let harga = document.getElementById("harga_permalam").value;

    let today = new Date().toISOString().split("T")[0];

    // Cegah tanggal sebelum hari ini
    if (masuk < today) {
        document.getElementById("tanggal_masuk").value = today;
        masuk = today;
    }
    if (keluar < today) {
        document.getElementById("tanggal_keluar").value = today;
        keluar = today;
    }

    if (masuk && keluar) {
        let tgl1 = new Date(masuk);
        let tgl2 = new Date(keluar);

        let selisih = (tgl2 - tgl1) / (1000 * 60 * 60 * 24);

        if (selisih > 0) {
            let total = selisih * harga;

            document.getElementById("total_harga_display").value =
                "Rp " + total.toLocaleString('id-ID');

            document.getElementById("total_harga").value = total;
        } else {
            document.getElementById("total_harga_display").value = "";
            document.getElementById("total_harga").value = "";
        }
    }
}


document.getElementById("tanggal_masuk").addEventListener("change", hitungTotal);
document.getElementById("tanggal_keluar").addEventListener("change", hitungTotal);
</script>

</body>
</html>
