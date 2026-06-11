<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_laporan = $_POST['judul_laporan'];
    $deskripsi     = $_POST['deskripsi'];
    $lokasi        = $_POST['lokasi'];

    if (!empty($judul_laporan) && !empty($deskripsi) && !empty($lokasi)) {
        $stmt = $pdo->prepare("INSERT INTO laporan (judul_laporan, deskripsi, lokasi) VALUES (?, ?, ?)");
        $stmt->execute([$judul_laporan, $deskripsi, $lokasi]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Pengaduan Fasilitas Kota</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="city-header">
    <h1>📝 Formulir Pelaporan</h1>
    <p>Laporkan kerusakan fasilitas umum untuk segera ditindaklanjuti dinas terkait</p>
</div>

<div class="container" style="max-width: 650px;">
    <div class="card">
        <div class="card-body">
            <form action="" method="POST" class="form-pengaduan" novalidate>
                <div class="form-group">
                    <label for="judul_laporan">Subjek / Judul Laporan Kerusakan</label>
                    <input type="text" id="judul_laporan" name="judul_laporan" class="form-control" placeholder="Contoh: Pipa Air Bersih Bocor di Trotoar" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Detail Kronologi / Kondisi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" placeholder="Sebutkan detail kerusakan, dampak bagi warga, atau ciri fasilitas publik terkait..." required></textarea>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi Spesifik / Nama Jalan / Kecamatan</label>
                    <input type="text" id="lokasi" name="lokasi" class="form-control" placeholder="Contoh: Jl. Merdeka No. 12, Samping Halte Busway" required>
                </div>
                <div class="d-flex" style="display: flex; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php" class="btn btn-secondary">Kembali ke Dasbor</a>
                    <button type="submit" class="btn btn-primary">Kirim Laporan Resmi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>