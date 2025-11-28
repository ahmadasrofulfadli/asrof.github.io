<?php
require 'db.php';
require_once(__DIR__ . '/dompdf/dompdf/vendor/autoload.php');
 // pastikan dompdf sudah diinstall: composer require dompdf/dompdf

use Dompdf\Dompdf;
use Dompdf\Options;

// Ambil parameter tahun & bulan
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;

$bulanNama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

if ($bulan > 0) {
    $judul = "Laporan Keuangan Bulan " . $bulanNama[$bulan - 1] . " $tahun";
    $where = "YEAR(tanggal)=$tahun AND MONTH(tanggal)=$bulan";
} else {
    $judul = "Laporan Keuangan Tahun $tahun";
    $where = "YEAR(tanggal)=$tahun";
}

// Ambil data
$pemasukan = $pdo->query("SELECT tanggal, keterangan, total AS jumlah FROM pemasukan WHERE $where ORDER BY tanggal ASC")->fetchAll(PDO::FETCH_ASSOC);
$pengeluaran = $pdo->query("SELECT tanggal, keterangan, jumlah FROM pengeluaran WHERE $where ORDER BY tanggal ASC")->fetchAll(PDO::FETCH_ASSOC);

$totalMasuk = array_sum(array_column($pemasukan, 'jumlah'));
$totalKeluar = array_sum(array_column($pengeluaran, 'jumlah'));
$laba = $totalMasuk - $totalKeluar;

// HTML PDF
$html = "
<style>
body { font-family: sans-serif; font-size: 12px; }
table { border-collapse: collapse; width: 100%; margin-top: 10px; }
th, td { border: 1px solid #555; padding: 6px; }
th { background: #eee; }
h2, h3 { text-align: center; }
</style>

<h2>$judul</h2>
<hr>

<h3 style='text-align:left;'>Pemasukan</h3>
<table>
<thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah (Rp)</th></tr></thead><tbody>";

if ($pemasukan) {
    foreach ($pemasukan as $p) {
        $html .= "<tr><td>{$p['tanggal']}</td><td>{$p['keterangan']}</td><td align='right'>".number_format($p['jumlah'],0,',','.')."</td></tr>";
    }
} else $html .= "<tr><td colspan='3' align='center'>Tidak ada data pemasukan</td></tr>";

$html .= "</tbody></table>";

$html .= "
<h3 style='text-align:left; margin-top:20px;'>Pengeluaran</h3>
<table>
<thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah (Rp)</th></tr></thead><tbody>";

if ($pengeluaran) {
    foreach ($pengeluaran as $p) {
        $html .= "<tr><td>{$p['tanggal']}</td><td>{$p['keterangan']}</td><td align='right'>".number_format($p['jumlah'],0,',','.')."</td></tr>";
    }
} else $html .= "<tr><td colspan='3' align='center'>Tidak ada data pengeluaran</td></tr>";

$html .= "</tbody></table>";

$html .= "
<h3 style='margin-top:20px;'>Ringkasan</h3>
<table>
<tr><td><b>Total Pemasukan</b></td><td align='right'>Rp ".number_format($totalMasuk,0,',','.')."</td></tr>
<tr><td><b>Total Pengeluaran</b></td><td align='right'>Rp ".number_format($totalKeluar,0,',','.')."</td></tr>
<tr><td><b>Laba Bersih</b></td><td align='right'>Rp ".number_format($laba,0,',','.')."</td></tr>
</table>

<p style='margin-top:40px; text-align:right;'>Dicetak pada: ".date('d-m-Y H:i')."</p>
";

// Generate PDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan_keuangan_$tahun.pdf", ["Attachment" => false]);
exit;
?>
