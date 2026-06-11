<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM laporan WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data arsip pengaduan kota tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_laporan = $_POST['judul_laporan'];
    $deskripsi     = $_POST['deskripsi'];
    $lokasi        = $_POST['lokasi'];

    $stmt = $pdo->prepare("UPDATE laporan SET judul_laporan = ?, deskripsi = ?, lokasi = ? WHERE id = ?");
    $stmt->execute([$judul_laporan, $deskripsi, $lokasi, $id]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koreksi Data Pengaduan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="city-header" style="background: linear-gradient(135deg, #1e3a8a, #b45309);">
    <h1>🛠️ Koreksi Informasi Pengaduan</h1>
    <p>Perbarui informasi atau spesifikasi lokasi pengaduan warga agar lebih akurat</p>
</div>

<div class="container" style="max-width: 650px;">
    <div class="card">
        <div class="card-body">
            <form action="" method="POST" class="form-pengaduan" novalidate>
                <div class="form-group">
                    <label for="judul_laporan">Judul Laporan</label>
                    <input type="text" id="judul_laporan" name="judul_laporan" class="form-control" value="<?= htmlspecialchars($data['judul_laporan']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Masalah</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi Fasilitas Publik</label>
                    <input type="text" id="lokasi" name="lokasi" class="form-control" value="<?= htmlspecialchars($data['lokasi']); ?>" required>
                </div>
                <div class="d-flex" style="display: flex; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php" class="btn btn-secondary">Batalkan Perubahan</a>
                    <button type="submit" class="btn btn-warning">Simpan Pembaruan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
