<?php
require('fpdf/fpdf.php');
require('db.php');

// Ambil total
$total_pemasukan = $pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM pemasukan")->fetchColumn();
$total_pengeluaran = $pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM pengeluaran")->fetchColumn();
$laba = $total_pemasukan - $total_pengeluaran;

// Ambil data
$pemasukan = $pdo->query("SELECT tanggal, keterangan, jumlah FROM pemasukan ORDER BY tanggal ASC")->fetchAll();
$pengeluaran = $pdo->query("SELECT tanggal, keterangan, jumlah FROM pengeluaran ORDER BY tanggal ASC")->fetchAll();

// Inisialisasi PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetTitle('Laporan Keuangan RPA');

// Judul
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 10, 'LAPORAN KEUANGAN RPA', 0, 1, 'C');
$pdf->Ln(5);

// === PEMASUKAN ===
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'PEMASUKAN', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(40, 7, 'Tanggal', 1);
$pdf->Cell(100, 7, 'Keterangan', 1);
$pdf->Cell(50, 7, 'Jumlah (Rp)', 1, 1);
foreach ($pemasukan as $row) {
    $pdf->Cell(40, 7, $row['tanggal'], 1);
    $pdf->Cell(100, 7, $row['keterangan'], 1);
    $pdf->Cell(50, 7, number_format($row['jumlah'], 0, ',', '.'), 1, 1);
}

// === PENGELUARAN ===
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'PENGELUARAN', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(40, 7, 'Tanggal', 1);
$pdf->Cell(100, 7, 'Keterangan', 1);
$pdf->Cell(50, 7, 'Jumlah (Rp)', 1, 1);
foreach ($pengeluaran as $row) {
    $pdf->Cell(40, 7, $row['tanggal'], 1);
    $pdf->Cell(100, 7, $row['keterangan'], 1);
    $pdf->Cell(50, 7, number_format($row['jumlah'], 0, ',', '.'), 1, 1);
}

// === RINGKASAN ===
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'RINGKASAN KEUANGAN', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(100, 7, 'Total Pemasukan', 1);
$pdf->Cell(90, 7, 'Rp ' . number_format($total_pemasukan, 0, ',', '.'), 1, 1);
$pdf->Cell(100, 7, 'Total Pengeluaran', 1);
$pdf->Cell(90, 7, 'Rp ' . number_format($total_pengeluaran, 0, ',', '.'), 1, 1);
$pdf->Cell(100, 7, 'Laba / Rugi', 1);
$pdf->Cell(90, 7, 'Rp ' . number_format($laba, 0, ',', '.'), 1, 1);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 7, 'Dicetak pada: ' . date('d-m-Y H:i:s'), 0, 1, 'R');

$pdf->Output('I', 'Laporan_Keuangan_RPA.pdf');
?>
