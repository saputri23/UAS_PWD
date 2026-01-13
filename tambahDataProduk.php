<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Katita Space</title>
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
                <i class="fas fa-plus-circle"></i> Form Tambah Produk Baru
            </h1>
            
            <!-- enctype="multipart/form-data" diperlukan untuk upload file -->
            <form action="simpanDataProduk.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="kode_produk"><i class="fas fa-barcode"></i> Kode Produk</label>
                    <input type="text" class="form-control" id="kode_produk" name="kode_produk" required 
                           placeholder="Contoh: CS-001">
                </div>
                
                <div class="form-group">
                    <label for="nama_produk"><i class="fas fa-coffee"></i> Nama Produk</label>
                    <input type="text" class="form-control" id="nama_produk" name="nama_produk" required 
                           placeholder="Contoh: Espresso Double Shot">
                </div>
                
                <div class="form-group">
                    <label for="kategori"><i class="fas fa-tags"></i> Kategori</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Coffee">Coffee</option>
                        <option value="Non-Coffee">Non-Coffee</option>
                        <option value="Mocktail">Mocktail</option>
                        <option value="Dessert">Dessert</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="harga"><i class="fas fa-tag"></i> Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" required 
                           placeholder="Contoh: 25000" min="0">
                </div>
                
                <div class="form-group">
                    <label for="stok"><i class="fas fa-boxes"></i> Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" required 
                           placeholder="Contoh: 50" min="0">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi"><i class="fas fa-file-alt"></i> Deskripsi Produk</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                              placeholder="Deskripsi produk..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="foto"><i class="fas fa-image"></i> Foto Produk</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                    <small class="text-muted">Format: JPG, PNG, GIF. Maks: 2MB</small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Produk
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