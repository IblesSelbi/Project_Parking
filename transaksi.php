<?php
require 'koneksi.php';

// LEFT JOIN agar semua kendaraan yg sudah masuk tetap tampil walau belum keluar/transaksi
$sql = "
  SELECT 
    k.plat_no,
    k.jenis_kendaraan,
    k.tanggal_masuk,
    t.tanggal_keluar,
    t.total_jam,
    t.total_harga,
    t.id_transaksi
  FROM tbl_kendaraan AS k
  LEFT JOIN tbl_transaksi AS t
    ON k.plat_no = t.plat_no
  ORDER BY k.tanggal_masuk DESC
";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Transaksi Parkir</title>
  <link rel="stylesheet" href="transaksi.css">
  <link rel="stylesheet" href="home1.css">
</head>
<body>

<!-- Background Image & Header -->
<div class="banner">
    <img src="asset/pexels-brett-sayles-1756957.jpg" alt="parking" class="fullscreen-image" />
    <div class="navbar">
        <a href="home.html">
            <img src="asset/parking alvaca1.png" alt="logo" class="logo">
        </a>
        <ul>
            <li><a href="login.php">Login</a></li>
            <li><a href="parking.html">Parking</a></li>
            <li><a href="transaksi.php">Transaksi</a></li>
            <li><a href="#">Laporan</a></li>
        </ul>
    </div>
    <div class="header-content">
        <h2>Daftar Transaksi & Kendaraan Masuk</h2>
        <a href="parking.html" class="btn">Tambah Kendaraan</a>
    </div>
    
    <!-- Tabel Data Transaksi -->
    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Plat Nomor</th>
                <th>Jenis Kendaraan</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Keluar</th>
                <th>Total Jam</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) {
                ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['plat_no']; ?></td>
                <td><?= $row['jenis_kendaraan']; ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
                <td><?= $row['tanggal_keluar'] ?? '-'; ?></td>
                <td><?= $row['total_jam'] ?? '-'; ?></td>
                <td><?= $row['total_harga'] ?? '-'; ?></td>
                <td>
                    <?php if($row['tanggal_keluar']): ?>
                        <a href="edit_transaksi.php?id=<?= $row['id_transaksi']; ?>" class="btn-edit">Edit</a>
                        <a href="hapus_transaksi.php?id=<?= $row['id_transaksi']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        <?php else: ?>
                            <a href="proses_keluar.php?plat_no=<?= $row['plat_no']; ?>" class="btn-edit">Kendaraan Keluar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
        
    </body>
    </html>
    