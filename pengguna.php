<?php
session_start();
require 'db.php';

// pastikan login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ambil data user login
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();


// tambah user baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, nama_lengkap, role, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $nama_lengkap, $role, $password]);
        $msg = "✅ Pengguna berhasil ditambahkan.";
    } catch (PDOException $e) {
        $msg = "❌ Gagal menambah pengguna: " . $e->getMessage();
    }
}

// hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) { // tidak bisa hapus diri sendiri
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        $msg = "🗑️ Pengguna telah dihapus.";
    } else {
        $msg = "⚠️ Tidak bisa menghapus akun sendiri.";
    }
}

// ambil daftar user
$stmt = $pdo->query("SELECT id, username, nama_lengkap, role, created_at FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="container-fluid">
  <h4>👥 Manajemen Pengguna</h4>
  
  <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?= htmlentities($msg) ?></div>
  <?php endif; ?>

  <!-- Form tambah user -->
  <div class="card p-3 mb-4">
    <h5>Tambah Pengguna Baru</h5>
    <form method="post" class="row g-2">
      <input type="hidden" name="add_user" value="1">
      <div class="col-md-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="col-md-3">
        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" required>
      </div>
      <div class="col-md-2">
        <select name="role" class="form-select">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="col-md-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="col-md-1">
        <button class="btn btn-success w-100">Tambah</button>
      </div>
    </form>
  </div>

  <!-- Tabel daftar pengguna -->
  <table class="table table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>Role</th>
        <th>Tanggal Buat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlentities($u['username']) ?></td>
          <td><?= htmlentities($u['nama_lengkap']) ?></td>
          <td><span class="badge bg-<?= $u['role']=='admin'?'primary':'secondary' ?>">
            <?= $u['role'] ?></span></td>
          <td><?= $u['created_at'] ?? '-' ?></td>
          <td>
            <?php if ($u['id'] !== $_SESSION['user_id']): ?>
              <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" 
                onclick="return confirm('Yakin hapus pengguna ini?')">Hapus</a>
            <?php else: ?>
              <span class="text-muted">Akun sendiri</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'partials/footer.php'; ?>
