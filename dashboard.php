<?php
include "koneksi.php";

// Hitung total produk
$sql_total = "SELECT COUNT(*) as total FROM produk";
$result_total = mysqli_query($koneksi, $sql_total);
$total_produk = mysqli_fetch_assoc($result_total)['total'];

// Hitung total stok
$sql_stok = "SELECT SUM(stok) as total_stok FROM produk";
$result_stok = mysqli_query($koneksi, $sql_stok);
$total_stok = mysqli_fetch_assoc($result_stok)['total_stok'];

// Hitung nilai aset (harga * stok)
$sql_aset = "SELECT SUM(harga * stok) as total_aset FROM produk";
$result_aset = mysqli_query($koneksi, $sql_aset);
$total_aset = mysqli_fetch_assoc($result_aset)['total_aset'];

// Ambil 5 produk terbaru
$sql_produk = "SELECT * FROM produk ORDER BY created_at DESC LIMIT 5";
$result_produk = mysqli_query($koneksi, $sql_produk);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Katita Space</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-coffee"></i>
                Katita Coffee & Space Management
            </div>
            <div class="nav-menu">
                <a href="tampilDataProduk.php"><i class="fas fa-list"></i> Data Produk</a>
                <a href="tambahDataProduk.php"><i class="fas fa-plus"></i> Tambah Produk</a>
                <a href="cetakDataProdukPdf.php"><i class="fas fa-print"></i> Cetak Laporan</a>
                <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt"></i> Dashboard Katita Space
            </h1>
            
            <!-- Statistik Cards -->
            <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
                <div class="product-card" style="background: linear-gradient(135deg, #00bfa5 0%, #009688 100%); color: white;">
                    <h3><i class="fas fa-boxes"></i> Total Produk</h3>
                    <h2 style="font-size: 48px; margin: 15px 0;"><?= $total_produk ?></h2>
                    <p>Jenis produk tersedia</p>
                </div>
                
                <div class="product-card" style="background: linear-gradient(135deg, #4db6ac 0%, #00796b 100%); color: white;">
                    <h3><i class="fas fa-cubes"></i> Total Stok</h3>
                    <h2 style="font-size: 48px; margin: 15px 0;"><?= $total_stok ?? 0 ?></h2>
                    <p>Unit produk tersedia</p>
                </div>
                
                <div class="product-card" style="background: linear-gradient(135deg, #80cbc4 0%, #004d40 100%); color: white;">
                    <h3><i class="fas fa-money-bill-wave"></i> Nilai Aset</h3>
                    <h2 style="font-size: 36px; margin: 15px 0;">Rp <?= number_format($total_aset ?? 0, 0, ',', '.') ?></h2>
                    <p>Total nilai persediaan</p>
                </div>
            </div>
            
            <!-- Produk Terbaru -->
            <h2 style="color: #00796b; margin-bottom: 20px;">
                <i class="fas fa-history"></i> Produk Terbaru
            </h2>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Tanggal Ditambah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result_produk)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['kode_produk']) ?></td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= $row['stok'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Quick Actions -->
            <div style="margin-top: 40px; padding-top: 20px; border-top: 2px solid #e0f2f1;">
                <h3 style="color: #00796b; margin-bottom: 20px;">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h3>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="tambahDataProduk.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Produk Baru
                    </a>
                    <a href="tampilDataProduk.php" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Lihat Semua Produk
                    </a>
                    <a href="cetakDataProdukPdf.php" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Katita Coffee & Space Management System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>