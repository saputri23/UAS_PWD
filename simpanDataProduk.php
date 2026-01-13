<?php
include "koneksi.php";

// Fungsi sanitasi data
function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data dari form
$kode_produk = bersih($_POST['kode_produk'] ?? '');
$nama_produk = bersih($_POST['nama_produk'] ?? '');
$kategori = bersih($_POST['kategori'] ?? '');
$harga = bersih($_POST['harga'] ?? '');
$stok = bersih($_POST['stok'] ?? '');
$deskripsi = bersih($_POST['deskripsi'] ?? '');

// Validasi data
if (empty($kode_produk) || empty($nama_produk) || empty($kategori) || empty($harga)) {
    die("Error: Data tidak lengkap!");
}

// Proses upload gambar
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
    die("Error: Upload foto gagal!");
}

$namaFile = $_FILES['foto']['name'];
$tmpFile = $_FILES['foto']['tmp_name'];
$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
$allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $allowedExt)) {
    die("Error: Format gambar tidak diizinkan!");
}

// Cek ukuran file (maks 2MB)
if ($_FILES['foto']['size'] > 2097152) {
    die("Error: Ukuran file terlalu besar! Maksimal 2MB.");
}

$namaFotoBaru = uniqid("produk_") . "." . $ext;
$folderUpload = "folderfoto/";

// Buat folder jika belum ada
if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0777, true);
}

if (!move_uploaded_file($tmpFile, $folderUpload . $namaFotoBaru)) {
    die("Error: Gagal menyimpan file gambar!");
}

// Simpan ke database
$sql = "INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok, deskripsi, foto) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sssdiss", $kode_produk, $nama_produk, $kategori, $harga, $stok, $deskripsi, $namaFotoBaru);

if ($stmt->execute()) {
    echo "<div class='alert alert-success'>";
    echo "<h3><i class='fas fa-check-circle'></i> Data produk berhasil disimpan!</h3>";
    echo "<p>Produk: $nama_produk</p>";
    echo "<a href='tampilDataProduk.php' class='btn btn-primary'><i class='fas fa-list'></i> Lihat Data Produk</a>";
    echo "</div>";
} else {
    echo "<div class='alert alert-error'>";
    echo "<h3><i class='fas fa-exclamation-circle'></i> Error: " . mysqli_error($koneksi) . "</h3>";
    echo "</div>";
}

$stmt->close();
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simpan Data - Katita Coffee & Space</title>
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
        </div>
    </div>
    
    <div class="container">
        <div class="main-content">
            <h1 class="page-title">Status Simpan Data</h1>
            <div style="text-align: center; padding: 50px 0;">
                <?php
                // Pesan sudah ditampilkan di atas
                ?>
            </div>
        </div>
    </div>
</body>
</html>