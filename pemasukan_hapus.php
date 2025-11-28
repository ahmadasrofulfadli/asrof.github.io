<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM pemasukan WHERE id = ?");
$stmt->execute([$id]);

header('Location: pemasukan.php?status=hapus_sukses');
exit;
