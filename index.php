<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$pdo = require __DIR__ . '/config/database.php';

// Statistic queries
$total_pasien = $pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$total_dokter = $pdo->query("SELECT COUNT(*) FROM dokter")->fetchColumn();
$total_obat = $pdo->query("SELECT COUNT(*) FROM obat")->fetchColumn();
$total_belum_lunas = $pdo->query("SELECT COUNT(*) FROM pembayaran WHERE status_pembayaran = 'Belum Lunas'")->fetchColumn();
$total_pendapatan = $pdo->query("SELECT COALESCE(SUM(total_bayar), 0) FROM pembayaran WHERE status_pembayaran = 'Lunas'")->fetchColumn();

// 10 latest rekam medis entries with patient and doctor details
$stmt_rm = $pdo->query("
    SELECT 
        rm.id_rekam_medis,
        rm.tgl_periksa,
        rm.diagnosa,
        p.nama_pasien,
        d.nama_dokter,
        pb.status_pembayaran
    FROM rekam_medis rm
    JOIN pasien p ON rm.id_pasien = p.id_pasien
    JOIN dokter d ON rm.id_dokter = d.id_dokter
    LEFT JOIN pembayaran pb ON rm.id_rekam_medis = pb.id_rekam_medis
    ORDER BY rm.id_rekam_medis DESC
    LIMIT 10
");
$latest_rekam_medis = $stmt_rm->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang di Sistem Informasi Rumah Sakit</p>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="stat-card stat-primary">
        <div class="stat-details">
            <span class="stat-label">Total Pasien</span>
            <span class="stat-number"><?= number_format($total_pasien, 0, ',', '.'); ?></span>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-hospital-user"></i></div>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-details">
            <span class="stat-label">Total Dokter</span>
            <span class="stat-number"><?= number_format($total_dokter, 0, ',', '.'); ?></span>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
    </div>

    <div class="stat-card stat-primary">
        <div class="stat-details">
            <span class="stat-label">Total Obat</span>
            <span class="stat-number"><?= number_format($total_obat, 0, ',', '.'); ?></span>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-pills"></i></div>
    </div>

    <div class="stat-card stat-warning">
        <div class="stat-details">
            <span class="stat-label">Belum Lunas</span>
            <span class="stat-number"><?= number_format($total_belum_lunas, 0, ',', '.'); ?></span>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
    </div>

    <div class="stat-card stat-success">
        <div class="stat-details">
            <span class="stat-label">Total Pendapatan</span>
            <span class="stat-number">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></span>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">10 Rekam Medis Terbaru</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Diagnosa</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($latest_rekam_medis) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($latest_rekam_medis as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['tgl_periksa'])); ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                            <td><?= htmlspecialchars($row['diagnosa']); ?></td>
                            <td>
                                <?php 
                                $status = $row['status_pembayaran'] ?? 'Belum Lunas';
                                if ($status === 'Lunas') {
                                    echo '<span class="badge badge-success">Lunas</span>';
                                } else {
                                    echo '<span class="badge badge-warning">Belum Lunas</span>';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 20px;">Belum ada data rekam medis</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
