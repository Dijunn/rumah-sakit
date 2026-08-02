<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Check if valid
$stmt = $pdo->prepare("SELECT pb.*, rm.tgl_periksa, p.nama_pasien, p.no_rm 
                       FROM pembayaran pb 
                       JOIN rekam_medis rm ON pb.id_rekam_medis = rm.id_rekam_medis 
                       JOIN pasien p ON rm.id_pasien = p.id_pasien 
                       WHERE pb.id_pembayaran = ? AND pb.status_pembayaran = 'Belum Lunas'");
$stmt->execute([$id]);
$bayar = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bayar) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmtUpdate = $pdo->prepare("UPDATE pembayaran SET status_pembayaran = 'Lunas', tgl_pembayaran = NOW() WHERE id_pembayaran = ?");
    $stmtUpdate->execute([$id]);
    header('Location: index.php?success=paid');
    exit;
}

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Konfirmasi Pembayaran</h1>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Detail Pembayaran</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>No Pembayaran</th>
                        <td>: <?= htmlspecialchars($bayar['no_pembayaran']) ?></td>
                    </tr>
                    <tr>
                        <th>Pasien</th>
                        <td>: <?= htmlspecialchars($bayar['no_rm'] . ' - ' . $bayar['nama_pasien']) ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Periksa</th>
                        <td>: <?= htmlspecialchars(date('d-m-Y H:i', strtotime($bayar['tgl_periksa']))) ?></td>
                    </tr>
                    <tr>
                        <th>Total Bayar</th>
                        <td>: <strong>Rp <?= number_format($bayar['total_bayar'], 0, ',', '.') ?></strong></td>
                    </tr>
                </table>
                <hr>
                <form method="POST">
                    <button type="submit" class="btn btn-success w-100"><i class="fa-solid fa-check"></i> Konfirmasi Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
