<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $jumlah = $_POST['jumlah'];

  $stmt = $pdo->prepare("INSERT INTO pengeluaran (tanggal, keterangan, jumlah) VALUES (?, ?, ?)");
  $stmt->execute([$tanggal, $keterangan, $jumlah]);

  header('Location: pengeluaran.php?status=sukses');
  exit;
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content">
  <div class="card p-4">
    <h4 class="mb-3">➕ Tambah Pengeluaran</h4>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Beli pakan ayam" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah (Rp)</label>
        <input type="number" name="jumlah" class="form-control" required>
      </div>
      <div class="d-flex justify-content-between">
        <a href="pengeluaran.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
