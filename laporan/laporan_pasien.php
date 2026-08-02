<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$dari_tanggal = $_GET['dari_tanggal'] ?? '';
$sampai_tanggal = $_GET['sampai_tanggal'] ?? '';

$sql = "SELECT * FROM pasien WHERE 1=1";
$params = [];

if (!empty($dari_tanggal) && !empty($sampai_tanggal)) {
    $sql .= " AND DATE(created_at) BETWEEN :dari AND :sampai";
    $params[':dari'] = $dari_tanggal;
    $params[':sampai'] = $sampai_tanggal;
} elseif (!empty($dari_tanggal)) {
    $sql .= " AND DATE(created_at) >= :dari";
    $params[':dari'] = $dari_tanggal;
} elseif (!empty($sampai_tanggal)) {
    $sql .= " AND DATE(created_at) <= :sampai";
    $params[':sampai'] = $sampai_tanggal;
}

$sql .= " ORDER BY id_pasien ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pasien_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Laporan Data Pasien</h1>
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
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
                <button type="button" class="btn btn-success" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak</button>
                <?php if (!empty($dari_tanggal) || !empty($sampai_tanggal)): ?>
                    <a href="laporan_pasien.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($dari_tanggal) || !empty($sampai_tanggal)): ?>
            <p class="mb-3"><strong>Periode:</strong> 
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
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Tgl Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Tgl Registrasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pasien_list)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data pasien pada periode ini</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pasien_list as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['no_rm']) ?></td>
                                <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                                <td><?= !empty($row['tgl_lahir']) ? date('d-m-Y', strtotime($row['tgl_lahir'])) : '-' ?></td>
                                <td>
                                    <?php 
                                        if ($row['jenis_kelamin'] === 'L') {
                                            echo 'Laki-laki';
                                        } elseif ($row['jenis_kelamin'] === 'P') {
                                            echo 'Perempuan';
                                        } else {
                                            echo htmlspecialchars($row['jenis_kelamin']);
                                        }
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['no_telepon'] ?? '-') ?></td>
                                <td><?= !empty($row['created_at']) ? date('d-m-Y', strtotime($row['created_at'])) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3" style="font-weight: bold;">
            Total Data Pasien: <?= count($pasien_list) ?>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
