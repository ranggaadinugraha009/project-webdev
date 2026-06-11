<?php
include 'koneksi.php';

// Fitur Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM laporan WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// Fitur Read
$stmt = $pdo->query("SELECT * FROM laporan ORDER BY tanggal_dibuat DESC");
$laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIP-KOTA: Pusat Pengaduan Fasilitas Publik</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="city-header">
    <h1>🏛️ SIP-KOTA</h1>
    <p>Sistem Informasi Pengaduan Infrastruktur & Fasilitas Publik</p>
</div>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2 style="margin:0; font-size:1.4rem; color:var(--text-main)">Daftar Laporan Masyarakat</h2>
            <a href="tambah.php" class="btn btn-primary">+ Ajukan Pengaduan Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 25%">Judul Aduan</th>
                            <th style="width: 40%">Deskripsi Masalah / Kerusakan</th>
                            <th style="width: 15%">Lokasi Distrik</th>
                            <th style="width: 15%; text-align: center;">Manajemen Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporan)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 3rem 0;">
                                    Belum ada pengaduan infrastruktur terdaftar untuk bulan ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($laporan as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><strong><?= htmlspecialchars($row['judul_laporan']); ?></strong></td>
                                    <td><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
                                    <td><span class="badge-location">📍 <?= htmlspecialchars($row['lokasi']); ?></span></td>
                                    <td style="text-align: center;">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning" style="padding: 0.4rem 0.8rem; margin-right: 4px;">Ubah</a>
                                        <button type="button" class="btn btn-danger" style="padding: 0.4rem 0.8rem;" 
                                                onclick="konfirmasiHapus(<?= $row['id']; ?>, '<?= addslashes(htmlspecialchars($row['judul_laporan'])); ?>')">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
