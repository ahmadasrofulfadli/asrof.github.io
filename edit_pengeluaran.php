<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

// Ambil data berdasarkan ID
if (!isset($_GET['id'])) {
  header('Location: pengeluaran.php');
  exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM pengeluaran WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
  die("Data tidak ditemukan!");
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $jumlah = $_POST['jumlah'];

  $stmt = $pdo->prepare("UPDATE pengeluaran SET tanggal=?, keterangan=?, jumlah=? WHERE id=?");
  $stmt->execute([$tanggal, $keterangan, $jumlah, $id]);

  header('Location: pengeluaran.php');
  exit;
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content">
  <h4>✏️ Edit Pengeluaran</h4>
  <div class="card p-3 mt-3">
    <form method="POST">
      <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
      </div>
      <div class="mb-3">
        <label>Keterangan</label>
        <input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars($data['keterangan']) ?>" required>
      </div>
      <div class="mb-3">
        <label>Jumlah (Rp)</label>
        <input type="number" name="jumlah" class="form-control" value="<?= htmlspecialchars($data['jumlah']) ?>" required>
      </div>
      <button type="submit" class="btn btn-success">Simpan Perubahan</button>
      <a href="pengeluaran.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
