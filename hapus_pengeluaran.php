<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
require 'db.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $stmt = $pdo->prepare("DELETE FROM pengeluaran WHERE id = ?");
  $stmt->execute([$id]);
}

header('Location: pengeluaran.php');
exit;
?>
