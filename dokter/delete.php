<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

$pdo = require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM dokter WHERE id_dokter = :id");
        $stmt->execute([':id' => $id]);
        header("Location: index.php?success=deleted");
        exit();
    } catch (PDOException $e) {
        // Handle foreign key constraint violation or DB exception
        header("Location: index.php?error=has_relations");
        exit();
    }
}

header("Location: index.php");
exit();
