<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM pemasukan WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
  die("Data tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $jenis = $_POST['jenis'];
  $jumlah = $_POST['jumlah'];
  $harga = $_POST['harga'];
  $total = $jumlah * $harga;

  $update = $pdo->prepare("UPDATE pemasukan SET tanggal=?, keterangan=?, jenis=?, jumlah=?, harga=?, total=? WHERE id=?");
  $update->execute([$tanggal, $keterangan, $jenis, $jumlah, $harga, $total, $id]);

  header('Location: pemasukan.php?status=update_sukses');
  exit;
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content">
  <div class="card p-4">
    <h4 class="mb-3">✏️ Edit Pemasukan</h4>
    <form method="post">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Jenis</label>
          <input type="text" name="jenis" class="form-control" value="<?= htmlentities($data['jenis']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" value="<?= htmlentities($data['keterangan']) ?>" required>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Harga Satuan (Rp)</label>
          <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Total (Rp)</label>
          <input type="number" class="form-control" id="total" value="<?= $data['total'] ?>" readonly>
        </div>
      </div>

      <div class="d-flex justify-content-between">
        <a href="pemasukan.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('input', function() {
  let jumlah = parseFloat(document.querySelector('[name="jumlah"]').value) || 0;
  let harga = parseFloat(document.querySelector('[name="harga"]').value) || 0;
  document.querySelector('#total').value = jumlah * harga;
});
</script>

<?php include 'partials/footer.php'; ?>
