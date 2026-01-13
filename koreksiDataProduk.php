<?php
include "koneksi.php";

$id = $_GET['kode'] ?? '';
$sql = "SELECT * FROM produk WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    die("Error: Produk tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Katita Space</title>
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
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <h1 class="page-title">
                <i class="fas fa-edit"></i> Edit Data Produk
            </h1>
            
            <form action="simpanKoreksiDataProduk.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $produk['id'] ?>">
                
                <div class="form-group">
                    <label for="kode_produk">Kode Produk</label>
                    <input type="text" class="form-control" id="kode_produk" name="kode_produk" 
                           value="<?= htmlspecialchars($produk['kode_produk']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                           value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="Coffee" <?= $produk['kategori'] == 'Coffee' ? 'selected' : '' ?>>Coffee</option>
                        <option value="Non-Coffee" <?= $produk['kategori'] == 'Non-Coffee' ? 'selected' : '' ?>>Non-Coffee</option>
                        <option value="Mocktail" <?= $produk['kategori'] == 'Mocktail' ? 'selected' : '' ?>>Mocktail</option>
                        <option value="Dessert" <?= $produk['kategori'] == 'Dessert' ? 'selected' : '' ?>>Dessert</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" 
                           value="<?= $produk['harga'] ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" 
                           value="<?= $produk['stok'] ?>" required min="0">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Produk</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Foto Saat Ini</label><br>
                    <?php if (!empty($produk['foto'])) : ?>
                        <img src="folderfoto/<?= $produk['foto'] ?>" width="120" style="border-radius: 8px; margin: 10px 0;"><br>
                    <?php else : ?>
                        <span class="text-muted">Belum ada foto</span><br>
                    <?php endif; ?>
                    
                    <label for="foto">Ganti Foto (Opsional)</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    <input type="hidden" name="foto_lama" value="<?= $produk['foto'] ?>">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="tampilDataProduk.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </form>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Katita Coffee & Space Management System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>