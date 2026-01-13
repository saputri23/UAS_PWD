<?php
include "koneksi.php";

$id = $_GET["kode"] ?? '';

if (empty($id)) {
    die("Error: ID produk tidak ditemukan!");
}

// Ambil data foto sebelum menghapus
$sql_foto = "SELECT foto FROM produk WHERE id = ?";
$stmt_foto = $koneksi->prepare($sql_foto);
$stmt_foto->bind_param("i", $id);
$stmt_foto->execute();
$result_foto = $stmt_foto->get_result();
$row_foto = $result_foto->fetch_assoc();

// Hapus file foto jika ada
if ($row_foto && !empty($row_foto['foto']) && file_exists("folderfoto/" . $row_foto['foto'])) {
    unlink("folderfoto/" . $row_foto['foto']);
}

// Hapus data dari database
$sql = "DELETE FROM produk WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: tampilDataProduk.php?message=deleted");
    exit();
} else {
    echo "Error: " . mysqli_error($koneksi);
}

$stmt->close();
$stmt_foto->close();
$koneksi->close();
?>