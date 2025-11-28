<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require 'db.php';

// === Ambil daftar tahun dari data (otomatis) ===
$stmt = $pdo->query("
    SELECT DISTINCT YEAR(tanggal) AS tahun FROM (
        SELECT tanggal FROM pemasukan
        UNION ALL
        SELECT tanggal FROM pengeluaran
    ) AS semua
    ORDER BY tahun DESC
");
$tahunList = $stmt->fetchAll(PDO::FETCH_COLUMN);

// === Ambil filter tahun dan bulan ===
$tahunDipilih = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');
$bulanDipilih = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;

$bulanNama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

// === Query kondisi ===
$whereTahun = "YEAR(tanggal) = $tahunDipilih";
$whereBulan = $bulanDipilih > 0 ? "AND MONTH(tanggal) = $bulanDipilih" : "";

// === Hitung total pemasukan & pengeluaran ===
$stmt = $pdo->query("SELECT COALESCE(SUM(total),0) FROM pemasukan WHERE $whereTahun $whereBulan");
$total_pendapatan = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM pengeluaran WHERE $whereTahun $whereBulan");
$total_pengeluaran = $stmt->fetchColumn();

$laba = $total_pendapatan - $total_pengeluaran;

// === Ambil data grafik ===
$stmt = $pdo->query("
    SELECT 
        MONTH(tanggal) AS bulan,
        SUM(total) AS total,
        'pemasukan' AS jenis
    FROM pemasukan
    WHERE $whereTahun
    GROUP BY bulan
    UNION ALL
    SELECT 
        MONTH(tanggal) AS bulan,
        SUM(jumlah) AS total,
        'pengeluaran' AS jenis
    FROM pengeluaran
    WHERE $whereTahun
    GROUP BY bulan
    ORDER BY bulan
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pendapatan = array_fill(1, 12, 0);
$pengeluaran = array_fill(1, 12, 0);
foreach ($data as $r) {
    if ($r['jenis'] === 'pemasukan') $pendapatan[(int)$r['bulan']] = (float)$r['total'];
    else $pengeluaran[(int)$r['bulan']] = (float)$r['total'];
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>📊 Laporan Keuangan</h4>

    <div class="d-flex align-items-center">
      <form method="get" class="d-flex align-items-center me-2">
        <select name="bulan" class="form-select me-2">
          <option value="0">-- Semua Bulan --</option>
          <?php for ($b = 1; $b <= 12; $b++): ?>
            <option value="<?= $b ?>" <?= $b == $bulanDipilih ? 'selected' : '' ?>><?= $bulanNama[$b - 1] ?></option>
          <?php endfor; ?>
        </select>

        <select name="tahun" class="form-select me-2">
          <?php foreach ($tahunList as $t): ?>
            <option value="<?= $t ?>" <?= $t == $tahunDipilih ? 'selected' : '' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-success">Tampilkan</button>
      </form>

      <a href="laporan_pdf.php?tahun=<?= $tahunDipilih ?>&bulan=<?= $bulanDipilih ?>" target="_blank" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
      </a>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card p-3 border-success shadow-sm">
        <h6 class="text-success">Total Pemasukan</h6>
        <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 border-danger shadow-sm">
        <h6 class="text-danger">Total Pengeluaran</h6>
        <h3>Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 border-primary shadow-sm">
        <h6 class="text-primary">Laba Bersih</h6>
        <h3>Rp <?= number_format($laba, 0, ',', '.') ?></h3>
      </div>
    </div>
  </div>

  <div class="card p-4 shadow-sm">
    <h5>
      Grafik Keuangan 
      <?= $bulanDipilih > 0 ? "Bulan {$bulanNama[$bulanDipilih - 1]}" : "Tahun $tahunDipilih" ?> 
      <?= $bulanDipilih > 0 ? $tahunDipilih : '' ?>
    </h5>
    <canvas id="chartBulanan"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartBulanan').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode(['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']) ?>,
    datasets: [
      { label: 'Pemasukan', data: <?= json_encode(array_values($pendapatan)) ?>, backgroundColor: 'rgba(54, 162, 235, 0.7)' },
      { label: 'Pengeluaran', data: <?= json_encode(array_values($pengeluaran)) ?>, backgroundColor: 'rgba(255, 99, 132, 0.7)' }
    ]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
    }
  }
});
</script>

<?php include 'partials/footer.php'; ?>
