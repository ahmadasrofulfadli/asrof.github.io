<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $jenis = $_POST['jenis'];
  $jumlah = $_POST['jumlah'];
  $harga = $_POST['harga'];
  
  // Hitung total otomatis
  $total = $jumlah * $harga;

  $stmt = $pdo->prepare("INSERT INTO pemasukan (tanggal, keterangan, jenis, jumlah, harga, total) 
                         VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$tanggal, $keterangan, $jenis, $jumlah, $harga, $total]);

  header('Location: pemasukan.php?status=sukses');
  exit;
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="content">
  <div class="card p-4 shadow-sm">
    <h4 class="mb-3 text-success"><i class="bi bi-plus-circle"></i> Tambah Pemasukan</h4>
    
    <form method="post">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Jenis</label>
          <input type="text" name="jenis" class="form-control" placeholder="Contoh:" ruired>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: " required>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Harga Satuan (Rp)</label>
          <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Total (Rp)</label>
          <!-- tambahkan name="total" agar bisa terkirim ke server -->
          <input type="number" name="total" id="total" class="form-control" readonly>
        </div>
      </div>

      <div class="d-flex justify-content-between mt-3">
        <a href="pemasukan.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
// Hitung total otomatis saat user menginput jumlah atau harga
document.addEventListener('input', function() {
  let jumlah = parseFloat(document.querySelector('[name="jumlah"]').value) || 0;
  let harga = parseFloat(document.querySelector('[name="harga"]').value) || 0;
  document.querySelector('#total').value = jumlah * harga;
});
</script>

<?php include 'partials/footer.php'; ?>
