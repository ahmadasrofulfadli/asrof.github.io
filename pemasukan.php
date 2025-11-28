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

// === Ambil data pemasukan berdasarkan bulan & tahun ===
$stmt = $pdo->prepare("
  SELECT id, tanggal, keterangan, jenis, jumlah, harga, total
  FROM pemasukan
  WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
  ORDER BY tanggal DESC
");
$stmt->execute([$bulan, $tahun]);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === Hitung total keseluruhan bulan itu ===
$total_bulan = 0;
foreach ($list as $r) {
  $total_bulan += $r['total'];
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
    <h4 class="mb-0 text-success">📒 Data Pemasukan Bulan <?= $nama_bulan[$bulan] ?> <?= $tahun ?></h4>
    <a href="pemasukan_tambah.php" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Tambah Data
    </a>
  </div>

  <!-- === Filter Bulan & Tahun === -->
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

   <!-- === Tabel Data === -->
  <div class="card shadow-sm border-0">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
      <span><i class="bi bi-table"></i> Daftar Pemasukan</span>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-success text-center">
            <tr>
              <th width="5%">No</th>
              <th width="12%">Tanggal</th>
              <th width="20%">Keterangan</th> <!-- lebih pendek -->
              <th width="12%">Jenis</th>
              <th width="8%">Jumlah</th>
              <th width="15%">Harga</th> <!-- diperlebar -->
              <th width="18%">Total</th> <!-- diperlebar -->
              <th width="10%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($list) === 0): ?>
              <tr>
                <td colspan="8" class="text-center text-muted py-4">
                  <i class="bi bi-info-circle"></i> Belum ada data pemasukan untuk bulan ini.
                </td>
              </tr>
            <?php else: ?>
              <?php $no=1; foreach ($list as $r): ?>
                <tr>
                  <td class="text-center fw-semibold"><?= $no++ ?></td>
                  <td class="text-center"><?= date('d-m-Y', strtotime($r['tanggal'])) ?></td>
                  <td><?= htmlentities($r['keterangan']) ?></td>
                  <td class="text-center"><?= htmlentities($r['jenis']) ?></td>
                  <td class="text-end"><?= number_format($r['jumlah'], 0, ',', '.') ?></td>
                  <td class="text-end">Rp <?= number_format($r['harga'], 0, ',', '.') ?></td>
                  <td class="text-end fw-bold text-success">Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
                  <td class="text-center">
                    <div class="btn-group btn-group-sm">
                      <a href="pemasukan_edit.php?id=<?= $r['id'] ?>" class="btn btn-warning text-white">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <a href="pemasukan_hapus.php?id=<?= $r['id'] ?>" 
                         class="btn btn-danger"
                         onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="bi bi-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- === Total Bulanan === -->
    <div class="card-footer text-end bg-light">
      <h5 class="mb-0">
        Total Pemasukan Bulan Ini: 
        <span class="text-success fw-bold">Rp <?= number_format($total_bulan, 0, ',', '.') ?></span>
      </h5>
    </div>
  </div>

<?php include 'partials/footer.php'; ?>
