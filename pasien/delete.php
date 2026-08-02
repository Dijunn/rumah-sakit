<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$id_pasien = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_pasien > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM pasien WHERE id_pasien = ?");
        $stmt->execute([$id_pasien]);
        
        header('Location: index.php?success=deleted');
        exit;
    } catch (PDOException $e) {
        $errorMessage = 'Data pasien tidak dapat dihapus karena masih memiliki riwayat rekam medis atau data terkait.';
        header('Location: index.php?error=' . urlencode($errorMessage));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
