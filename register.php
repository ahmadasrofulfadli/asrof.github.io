<?php
require 'db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);

    // cek username sudah ada?
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $error = 'Username sudah digunakan!';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$username, $hash, $fullname]);
        $success = 'Akun berhasil dibuat! Silakan login.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun - RPA Keuangan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('bg-login.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .register-box {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 4px 25px rgba(0, 0, 0, 0.3);
      width: 400px;
      padding: 30px;
      text-align: center;
    }

    .btn-register {
      background-color: #007bff;
      color: white;
      width: 100%;
      border-radius: 10px;
      padding: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-register:hover { background-color: #0056b3; }

    .link-login {
      display: block;
      margin-top: 15px;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="register-box">
    <h3>📝 Daftar Akun Baru</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <input type="text" name="fullname" class="form-control" placeholder="Nama Lengkap" required>
      </div>
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn-register">Daftar Sekarang</button>
    </form>

    <a href="index.php" class="link-login text-decoration-none">Sudah punya akun? Login di sini</a>
  </div>
</body>
</html>
