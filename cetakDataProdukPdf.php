<?php
require __DIR__ . '/fpdf186/fpdf.php';
require 'koneksi.php';

class PDF extends FPDF {
    // Header
    function Header() {
        // Logo
        $this->Image('logo.png', 10, 6, 30);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(80);
        // Title
        $this->Cell(30, 10, 'LAPORAN DATA PRODUK KATITA SPACE', 0, 0, 'C');
        // Line break
        $this->Ln(20);
    }
    
    // Footer
    function Footer() {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
    
    // Colored table
    function FancyTable($header, $data) {
        // Colors, line width and bold font
        $this->SetFillColor(0, 191, 165);
        $this->SetTextColor(255);
        $this->SetDrawColor(0, 150, 136);
        $this->SetLineWidth(.3);
        $this->SetFont('', 'B');
        // Header
        $w = array(10, 30, 50, 30, 30, 40);
        for($i = 0; $i < count($header); $i++)
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        $this->Ln();
        // Color and font restoration
        $this->SetFillColor(224, 235, 255);
        $this->SetTextColor(0);
        $this->SetFont('');
        // Data
        $fill = false;
        $no = 1;
        foreach($data as $row) {
            $this->Cell($w[0], 6, $no++, 'LR', 0, 'C', $fill);
            $this->Cell($w[1], 6, $row['kode_produk'], 'LR', 0, 'L', $fill);
            $this->Cell($w[2], 6, substr($row['nama_produk'], 0, 30), 'LR', 0, 'L', $fill);
            $this->Cell($w[3], 6, $row['kategori'], 'LR', 0, 'C', $fill);
            $this->Cell($w[4], 6, 'Rp ' . number_format($row['harga'], 0, ',', '.'), 'LR', 0, 'R', $fill);
            $this->Cell($w[5], 6, $row['stok'], 'LR', 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }
        // Closing line
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

// Query data
$sql = "SELECT * FROM produk ORDER BY kategori, nama_produk";
$result = mysqli_query($koneksi, $sql);

// Prepare data for PDF
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Hitung total aset
$total_aset = 0;
foreach ($data as $row) {
    $total_aset += $row['harga'] * $row['stok'];
}

// PDF Generation
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Tanggal cetak
$pdf->Cell(0, 10, 'Tanggal Cetak: ' . date('d/m/Y H:i:s'), 0, 1);
$pdf->Ln(10);

// Header tabel
$header = array('No', 'Kode Produk', 'Nama Produk', 'Kategori', 'Harga', 'Stok');
$pdf->FancyTable($header, $data);

// Total aset
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Total Nilai Aset: Rp ' . number_format($total_aset, 0, ',', '.'), 0, 1);

$pdf->Output('I', 'Laporan_Produk_Katita_Space' . date('Ymd') . '.pdf');
?>