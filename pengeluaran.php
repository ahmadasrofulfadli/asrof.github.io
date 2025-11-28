<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

// === Ambil filter bulan & tahun (default: bulan & tahun sekarang) ===
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// === Ambil data pengeluaran berdasarkan bulan & tahun ===
$stmt = $pdo->prepare("
  SELECT id, tanggal, keterangan, jumlah
  FROM pengeluaran
  WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
  ORDER BY tanggal DESC
");
$stmt->execute([$bulan, $tahun]);
$pengeluaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === Hitung total pengeluaran bulan ini ===
$total_bulan = 0;
foreach ($pengeluaran as $p) {
  $total_bulan += $p['jumlah'];
}

// === Nama bulan untuk dropdown ===
$nama_bulan = [
  1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni',
  7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
];
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>💸 Daftar Pengeluaran Bulan <?= $nama_bulan[$bulan] ?> <?= $tahun ?></h4>
    <a href="tambah_pengeluaran.php" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Pengeluaran
    </a>
  </div>

  <!-- Filter Bulan & Tahun -->
  <form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
      <select name="bulan" class="form-select" required>
        <?php foreach ($nama_bulan as $num => $nama): ?>
          <option value="<?= $num ?>" <?= $num == $bulan ? 'selected' : '' ?>>
            <?= $nama ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="tahun" class="form-select" required>
        <?php for ($t = date('Y'); $t >= 2020; $t--): ?>
          <option value="<?= $t ?>" <?= $t == $tahun ? 'selected' : '' ?>><?= $t ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-funnel"></i> Filter
      </button>
    </div>
  </form>

  <div class="card p-3 shadow-sm">
    <table class="table table-striped align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Keterangan</th>
          <th>Jumlah (Rp)</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <?php if (count($pengeluaran) === 0): ?>
          <tr>
            <td colspan="5" class="text-muted">Belum ada data pengeluaran untuk bulan ini.</td>
          </tr>
        <?php else: ?>
          <?php $no = 1; foreach ($pengeluaran as $p): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($p['tanggal']) ?></td>
              <td><?= htmlspecialchars($p['keterangan']) ?></td>
              <td class="text-end">Rp <?= number_format($p['jumlah'], 0, ',', '.') ?></td>
              <td>
                <a href="edit_pengeluaran.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="hapus_pengeluaran.php?id=<?= $p['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                  <i class="bi bi-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- Total Bulanan -->
    <div class="text-end mt-3">
      <h5>Total Pengeluaran Bulan Ini:
        <span class="text-danger fw-bold">Rp <?= number_format($total_bulan, 0, ',', '.') ?></span>
      </h5>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
