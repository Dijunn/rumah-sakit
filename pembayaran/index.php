<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$statusFilter = $_GET['status'] ?? 'Semua';

$sql = "SELECT pb.id_pembayaran, pb.no_pembayaran, p.nama_pasien, rm.tgl_periksa, pb.total_bayar, pb.status_pembayaran 
        FROM pembayaran pb
        JOIN rekam_medis rm ON pb.id_rekam_medis = rm.id_rekam_medis
        JOIN pasien p ON rm.id_pasien = p.id_pasien";

$params = [];
if ($statusFilter !== 'Semua') {
    $sql .= " WHERE pb.status_pembayaran = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY pb.id_pembayaran DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pembayaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="page-header mb-4">
    <h1 class="page-title">Data Pembayaran</h1>
</div>

<?php if (isset($_GET['success']) && $_GET['success'] == 'paid'): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('success', 'Pembayaran berhasil dikonfirmasi.');
        });
    </script>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="mb-4 filter-form">
            <div class="form-group" style="max-width: 300px; display: flex; gap: 10px; align-items: center;">
                <label for="status" class="mb-0">Status:</label>
                <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                    <option value="Semua" <?= $statusFilter === 'Semua' ? 'selected' : '' ?>>Semua</option>
                    <option value="Lunas" <?= $statusFilter === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="Belum Lunas" <?= $statusFilter === 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pembayaran</th>
                        <th>Pasien</th>
                        <th>Tanggal Periksa</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pembayaran)): ?>
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pembayaran.</td>
                    </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($pembayaran as $pb): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($pb['no_pembayaran']) ?></td>
                            <td><?= htmlspecialchars($pb['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($pb['tgl_periksa']))) ?></td>
                            <td>Rp <?= number_format($pb['total_bayar'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($pb['status_pembayaran'] === 'Lunas'): ?>
                                    <span class="badge badge-success">Lunas</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Belum Lunas</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($pb['status_pembayaran'] === 'Belum Lunas'): ?>
                                    <a href="bayar.php?id=<?= $pb['id_pembayaran'] ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-money-check-dollar"></i> Bayar</a>
                                <?php endif; ?>
                                <a href="nota.php?id=<?= $pb['id_pembayaran'] ?>" class="btn btn-primary btn-sm" target="_blank"><i class="fa-solid fa-receipt"></i> Nota</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
