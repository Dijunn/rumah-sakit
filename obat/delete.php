<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM obat WHERE id_obat = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?success=deleted');
    exit;
} catch (PDOException $e) {
    $errorMessage = 'Data obat tidak dapat dihapus karena sedang digunakan dalam transaksi resep medis.';
    header('Location: index.php?error=' . urlencode($errorMessage));
    exit;
}
