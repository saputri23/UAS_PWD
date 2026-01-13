<?php
include "koneksi.php";
include "style.css";

$data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
$nourut = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Katita Coffee & Space </title>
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
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <h1 class="page-title">
                <i class="fas fa-coffee"></i> Daftar Produk Katita Coffee & Space
            </h1>
            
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
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th colspan="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <?php $nourut++; ?>
                        <tr>
                            <td><?= $nourut ?></td>
                            <td><?= htmlspecialchars($row['kode_produk']) ?></td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= $row['stok'] ?></td>
                            <td><?= substr(htmlspecialchars($row['deskripsi']), 0, 50) ?>...</td>
                            <td>
                                <?php if (!empty($row['foto'])) : ?>
                                    <img src="folderfoto/<?= $row['foto'] ?>" alt="<?= $row['nama_produk'] ?>">
                                <?php else : ?>
                                    <span class="text-muted">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="koreksiDataProduk.php?kode=<?= $row['id'] ?>" class="btn btn-secondary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                            <td>
                                <a href="hapusDataProduk.php?kode=<?= $row['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Yakin hapus produk <?= $row['nama_produk'] ?>?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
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