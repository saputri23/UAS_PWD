<?php
include "koneksi.php";

// Fungsi sanitasi
function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data dari form
$id = $_POST['id'] ?? '';
$kode_produk = bersih($_POST['kode_produk'] ?? '');
$nama_produk = bersih($_POST['nama_produk'] ?? '');
$kategori = bersih($_POST['kategori'] ?? '');
$harga = bersih($_POST['harga'] ?? '');
$stok = bersih($_POST['stok'] ?? '');
$deskripsi = bersih($_POST['deskripsi'] ?? '');
$foto_lama = $_POST['foto_lama'] ?? '';

// Validasi
if (empty($id)) {
    die("Error: ID produk tidak ditemukan!");
}

// Proses foto
$foto = $foto_lama;

// Jika ada upload foto baru
if (!empty($_FILES['foto']['name'])) {
    $namaFile = $_FILES['foto']['name'];
    $tmpFile = $_FILES['foto']['tmp_name'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($ext, $allowedExt)) {
        die("Error: Format gambar tidak diizinkan!");
    }
    
    // Hapus foto lama jika ada
    if (!empty($foto_lama) && file_exists("folderfoto/$foto_lama")) {
        unlink("folderfoto/$foto_lama");
    }
    
    $namaBaru = uniqid("produk_") . "." . $ext;
    $folderUpload = "folderfoto/";
    
    if (move_uploaded_file($tmpFile, $folderUpload . $namaBaru)) {
        $foto = $namaBaru;
    } else {
        die("Error: Gagal mengupload foto!");
    }
}

// Update database
$sql = "UPDATE produk SET 
        kode_produk = ?, 
        nama_produk = ?, 
        kategori = ?, 
        harga = ?, 
        stok = ?, 
        deskripsi = ?, 
        foto = ? 
        WHERE id = ?";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sssdisss", $kode_produk, $nama_produk, $kategori, $harga, $stok, $deskripsi, $foto, $id);

if ($stmt->execute()) {
    header("Location: tampilDataProduk.php?message=updated");
    exit();
} else {
    echo "Error: " . mysqli_error($koneksi);
}

$stmt->close();
$koneksi->close();
?>