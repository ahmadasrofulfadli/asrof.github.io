<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

// === Ambil tahun & bulan (default: bulan & tahun sekarang) ===
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');

// === Hitung total pemasukan (pakai kolom total) ===
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM pemasukan WHERE YEAR(tanggal) = ?");
$stmt->execute([$tahun]);
$total_pendapatan = $stmt->fetchColumn();

// === Hitung total pengeluaran (pakai kolom jumlah) ===
$stmt = $pdo->prepare("SELECT COALESCE(SUM(jumlah), 0) FROM pengeluaran WHERE YEAR(tanggal) = ?");
$stmt->execute([$tahun]);
$total_pengeluaran = $stmt->fetchColumn();

// === Hitung laba bersih ===
$laba = $total_pendapatan - $total_pengeluaran;

// === Ambil data harian untuk bulan yang dipilih ===
$stmt = $pdo->prepare("
SELECT 
  DAY(tanggal) AS hari,
  SUM(CASE WHEN sumber='pemasukan' THEN nilai ELSE 0 END) AS pendapatan,
  SUM(CASE WHEN sumber='pengeluaran' THEN nilai ELSE 0 END) AS pengeluaran
FROM (
  SELECT tanggal, total AS nilai, 'pemasukan' AS sumber FROM pemasukan
  UNION ALL
  SELECT tanggal, jumlah AS nilai, 'pengeluaran' AS sumber FROM pengeluaran
) AS gabungan
WHERE YEAR(tanggal)=? AND MONTH(tanggal)=?
GROUP BY hari
ORDER BY hari
");
$stmt->execute([$tahun, $bulan]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === Siapkan data untuk chart ===
$labels = [];
$dataPend = [];
$dataPeng = [];

foreach ($rows as $r) {
  $labels[] = "Hari " . $r['hari'];
  $dataPend[] = (float)$r['pendapatan'];
  $dataPeng[] = (float)$r['pengeluaran'];
}

// === Nama bulan untuk tampilan ===
$bulanNama = [
  'Januari','Februari','Maret','April','Mei','Juni',
  'Juli','Agustus','September','Oktober','November','Desember'
];
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-md-8">
      <h4>📊 Dashboard Keuangan <?= $bulanNama[$bulan - 1] ?> <?= $tahun ?></h4>
    </div>
    <div class="col-md-4 text-end">
      <form method="get" class="d-inline">
        <select name="bulan" class="form-select d-inline w-auto" onchange="this.form.submit()">
          <?php for ($b = 1; $b <= 12; $b++): ?>
            <option value="<?= $b ?>" <?= $b == $bulan ? 'selected' : '' ?>>
              <?= $bulanNama[$b - 1] ?>
            </option>
          <?php endfor; ?>
        </select>
        <select name="tahun" class="form-select d-inline w-auto" onchange="this.form.submit()">
          <?php for ($t = date('Y'); $t >= 2020; $t--): ?>
            <option value="<?= $t ?>" <?= $t == $tahun ? 'selected' : '' ?>><?= $t ?></option>
          <?php endfor; ?>
        </select>
      </form>
    </div>
  </div>

  <div class="row mb-4 text-center">
    <div class="col-md-4">
      <div class="card bg-success text-white p-3 shadow">
        <h6>Total Pendapatan Tahun <?= $tahun ?></h6>
        <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-danger text-white p-3 shadow">
        <h6>Total Pengeluaran Tahun <?= $tahun ?></h6>
        <h3>Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-primary text-white p-3 shadow">
        <h6>Laba Bersih</h6>
        <h3>Rp <?= number_format($laba, 0, ',', '.') ?></h3>
      </div>
    </div>
  </div>

  <div class="card p-3 shadow">
    <h5 class="mb-3">📅 Grafik Harian Bulan <?= $bulanNama[$bulan - 1] ?> <?= $tahun ?></h5>
    <canvas id="chartBulanan" height="100"></canvas>
  </div>
</div>

<script>
const labels = <?= json_encode($labels) ?>;
const pendapatan = <?= json_encode($dataPend) ?>;
const pengeluaran = <?= json_encode($dataPeng) ?>;

const ctx = document.getElementById('chartBulanan').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      { label: 'Pendapatan', data: pendapatan, borderColor: 'green', fill: false, tension: 0.3 },
      { label: 'Pengeluaran', data: pengeluaran, borderColor: 'red', fill: false, tension: 0.3 }
    ]
  },
  options: {
    responsive: true,
    scales: { 
      y: { 
        beginAtZero: true,
        ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
      } 
    }
  }
});
</script>

<?php include 'partials/footer.php'; ?>
