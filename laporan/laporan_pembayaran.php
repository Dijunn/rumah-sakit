<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$dari_tanggal = $_GET['dari_tanggal'] ?? '';
$sampai_tanggal = $_GET['sampai_tanggal'] ?? '';
$status_pembayaran = $_GET['status_pembayaran'] ?? 'semua';

$sql = "SELECT p.*, rm.tgl_periksa, pas.nama_pasien, pas.no_rm 
        FROM pembayaran p 
        JOIN rekam_medis rm ON p.id_rekam_medis = rm.id_rekam_medis 
        JOIN pasien pas ON rm.id_pasien = pas.id_pasien 
        WHERE 1=1";

$params = [];

if (!empty($dari_tanggal) && !empty($sampai_tanggal)) {
    $sql .= " AND DATE(rm.tgl_periksa) BETWEEN :dari AND :sampai";
    $params[':dari'] = $dari_tanggal;
    $params[':sampai'] = $sampai_tanggal;
} elseif (!empty($dari_tanggal)) {
    $sql .= " AND DATE(rm.tgl_periksa) >= :dari";
    $params[':dari'] = $dari_tanggal;
} elseif (!empty($sampai_tanggal)) {
    $sql .= " AND DATE(rm.tgl_periksa) <= :sampai";
    $params[':sampai'] = $sampai_tanggal;
}

if ($status_pembayaran !== 'semua' && !empty($status_pembayaran)) {
    $sql .= " AND p.status_pembayaran = :status";
    $params[':status'] = $status_pembayaran;
}

$sql .= " ORDER BY p.id_pembayaran DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pembayaran_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate summary statistics
$total_pendapatan = 0; // SUM of Lunas
$total_belum_lunas = 0; // SUM of Belum Lunas
$jumlah_transaksi = count($pembayaran_list);
$grand_total = 0;

foreach ($pembayaran_list as $item) {
    $total_bayar = (float)$item['total_bayar'];
    $grand_total += $total_bayar;
    if ($item['status_pembayaran'] === 'Lunas') {
        $total_pendapatan += $total_bayar;
    } else {
        $total_belum_lunas += $total_bayar;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Laporan Pembayaran</h1>
</div>

<div class="card no-print mb-4">
    <div class="card-body">
        <form method="GET" action="" class="filter-form d-flex align-items-end gap-3 flex-wrap">
            <div class="form-group">
                <label for="dari_tanggal" class="form-label">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" id="dari_tanggal" class="form-control" value="<?= htmlspecialchars($dari_tanggal) ?>">
            </div>
            <div class="form-group">
                <label for="sampai_tanggal" class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" id="sampai_tanggal" class="form-control" value="<?= htmlspecialchars($sampai_tanggal) ?>">
            </div>
            <div class="form-group">
                <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                <select name="status_pembayaran" id="status_pembayaran" class="form-control">
                    <option value="semua" <?= $status_pembayaran === 'semua' ? 'selected' : '' ?>>Semua</option>
                    <option value="Lunas" <?= $status_pembayaran === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="Belum Lunas" <?= $status_pembayaran === 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
                <button type="button" class="btn btn-success" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak</button>
                <?php if (!empty($dari_tanggal) || !empty($sampai_tanggal) || $status_pembayaran !== 'semua'): ?>
                    <a href="laporan_pembayaran.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="stats-grid mb-4 d-flex gap-3 flex-wrap">
    <div class="stat-card" style="flex: 1; min-width: 200px;">
        <div class="stat-label">Total Pendapatan (Lunas)</div>
        <div class="stat-number" style="color: #28a745;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
    </div>
    <div class="stat-card" style="flex: 1; min-width: 200px;">
        <div class="stat-label">Belum Lunas</div>
        <div class="stat-number" style="color: #dc3545;">Rp <?= number_format($total_belum_lunas, 0, ',', '.') ?></div>
    </div>
    <div class="stat-card" style="flex: 1; min-width: 200px;">
        <div class="stat-label">Jumlah Transaksi</div>
        <div class="stat-number"><?= $jumlah_transaksi ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($dari_tanggal) || !empty($sampai_tanggal)): ?>
            <p class="mb-3"><strong>Periode Tanggal Periksa:</strong> 
                <?= $dari_tanggal ? date('d-m-Y', strtotime($dari_tanggal)) : 'Awal' ?> 
                s/d 
                <?= $sampai_tanggal ? date('d-m-Y', strtotime($sampai_tanggal)) : 'Akhir' ?>
            </p>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pembayaran</th>
                        <th>Pasien</th>
                        <th>Tanggal Periksa</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Tgl Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pembayaran_list)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data pembayaran pada periode ini</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pembayaran_list as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['no_pembayaran']) ?></td>
                                <td>
                                    <?= htmlspecialchars($row['nama_pasien']) ?><br>
                                    <small style="color: #6c757d;"><?= htmlspecialchars($row['no_rm']) ?></small>
                                </td>
                                <td><?= !empty($row['tgl_periksa']) ? date('d-m-Y', strtotime($row['tgl_periksa'])) : '-' ?></td>
                                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['status_pembayaran'] === 'Lunas'): ?>
                                        <span class="badge badge-success">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= !empty($row['tgl_pembayaran']) ? date('d-m-Y', strtotime($row['tgl_pembayaran'])) : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3" style="font-weight: bold;">
            Total Transaksi: <?= $jumlah_transaksi ?> | Total Nilai Tagihan: Rp <?= number_format($grand_total, 0, ',', '.') ?>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
