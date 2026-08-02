<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID tidak valid");
}

$stmt = $pdo->prepare("SELECT pb.*, rm.tgl_periksa, rm.biaya_dokter, p.nama_pasien, p.no_rm, d.nama_dokter 
                       FROM pembayaran pb 
                       JOIN rekam_medis rm ON pb.id_rekam_medis = rm.id_rekam_medis 
                       JOIN pasien p ON rm.id_pasien = p.id_pasien 
                       JOIN dokter d ON rm.id_dokter = d.id_dokter
                       WHERE pb.id_pembayaran = ?");
$stmt->execute([$id]);
$bayar = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bayar) {
    die("Data tidak ditemukan");
}

$stmtResep = $pdo->prepare("SELECT rd.*, o.nama_obat 
                            FROM resep_detail rd 
                            JOIN obat o ON rd.id_obat = o.id_obat 
                            WHERE rd.id_rekam_medis = ?");
$stmtResep->execute([$bayar['id_rekam_medis']]);
$resep = $stmtResep->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran - <?= htmlspecialchars($bayar['no_pembayaran']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background-color: #fff; padding: 20px; font-family: Arial, sans-serif; }
        .nota-container { max-width: 800px; margin: 0 auto; border: 1px solid #ddd; padding: 30px; border-radius: 5px; }
        .nota-header { text-align: center; margin-bottom: 20px; }
        .nota-header h2 { margin: 0; padding: 0; }
        .nota-header p { margin: 5px 0; color: #666; }
        .horizontal-line { border-top: 2px solid #333; margin: 20px 0; }
        .nota-info { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .nota-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .nota-table th, .nota-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .nota-table th { background-color: #f9f9f9; }
        .text-right { text-align: right !important; }
        .status-stamp { font-size: 24px; font-weight: bold; text-align: center; margin-top: 20px; padding: 10px; border: 3px solid; display: inline-block; transform: rotate(-5deg); }
        .status-lunas { color: #28a745; border-color: #28a745; }
        .status-belum { color: #dc3545; border-color: #dc3545; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .nota-container { border: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="mb-3 no-print text-center">
    <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Cetak Nota</button>
    <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</div>

<div class="nota-container">
    <div class="nota-header">
        <h2>RUMAH SAKIT SEHAT SENTOSA</h2>
        <p>Jl. Kesehatan No. 123, Kota Sehat, Indonesia</p>
        <p>Telp: (021) 12345678 | Email: info@rssehatsentosa.com</p>
    </div>
    
    <div class="horizontal-line"></div>

    <div class="nota-info">
        <div>
            <strong>Informasi Pasien:</strong><br>
            Nama: <?= htmlspecialchars($bayar['nama_pasien']) ?><br>
            No. RM: <?= htmlspecialchars($bayar['no_rm']) ?><br>
            Dokter: <?= htmlspecialchars($bayar['nama_dokter']) ?>
        </div>
        <div style="text-align: right;">
            <strong>Informasi Invoice:</strong><br>
            No. Pembayaran: <?= htmlspecialchars($bayar['no_pembayaran']) ?><br>
            Tanggal: <?= htmlspecialchars(date('d-m-Y', strtotime($bayar['tgl_periksa']))) ?><br>
            Status: <?= htmlspecialchars($bayar['status_pembayaran']) ?>
        </div>
    </div>

    <table class="nota-table">
        <thead>
            <tr>
                <th>Rincian Biaya</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Pemeriksaan Dokter</td>
                <td class="text-right">1</td>
                <td class="text-right">Rp <?= number_format($bayar['biaya_dokter'], 0, ',', '.') ?></td>
            </tr>
            <?php foreach ($resep as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['nama_obat']) ?></td>
                <td class="text-right"><?= htmlspecialchars($r['jumlah']) ?></td>
                <td class="text-right">Rp <?= number_format($r['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="text-right">Total Bayar</th>
                <th class="text-right">Rp <?= number_format($bayar['total_bayar'], 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div style="text-align: right;">
        <?php if ($bayar['status_pembayaran'] === 'Lunas'): ?>
            <div class="status-stamp status-lunas">LUNAS</div>
        <?php else: ?>
            <div class="status-stamp status-belum">BELUM LUNAS</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
