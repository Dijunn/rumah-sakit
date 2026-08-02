<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$filter_stok = $_GET['filter_stok'] ?? 'semua';

$sql = "SELECT * FROM obat WHERE 1=1";
$params = [];

if ($filter_stok === 'rendah') {
    $sql .= " AND stok < 10";
} elseif ($filter_stok === 'habis') {
    $sql .= " AND stok = 0";
}

$sql .= " ORDER BY stok ASC, nama_obat ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$obat_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate summary metrics for the report
$total_jenis_obat = count($obat_list);
$total_item_stok = 0;
$stok_rendah_count = 0;
$stok_habis_count = 0;

foreach ($obat_list as $item) {
    $total_item_stok += (int)$item['stok'];
    if ((int)$item['stok'] == 0) {
        $stok_habis_count++;
    }
    if ((int)$item['stok'] < 10) {
        $stok_rendah_count++;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Laporan Stok Obat</h1>
</div>

<div class="card no-print mb-4">
    <div class="card-body">
        <form method="GET" action="" class="filter-form d-flex align-items-end gap-3 flex-wrap">
            <div class="form-group">
                <label for="filter_stok" class="form-label">Filter Stok</label>
                <select name="filter_stok" id="filter_stok" class="form-control">
                    <option value="semua" <?= $filter_stok === 'semua' ? 'selected' : '' ?>>Semua</option>
                    <option value="rendah" <?= $filter_stok === 'rendah' ? 'selected' : '' ?>>Stok Rendah (&lt; 10)</option>
                    <option value="habis" <?= $filter_stok === 'habis' ? 'selected' : '' ?>>Stok Habis (= 0)</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
                <button type="button" class="btn btn-success" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak</button>
                <?php if ($filter_stok !== 'semua'): ?>
                    <a href="laporan_stok.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Obat</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($obat_list)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data stok obat</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($obat_list as $index => $row): ?>
                            <?php 
                                $stok = (int)$row['stok'];
                                $is_empty = ($stok == 0);
                                $is_low = ($stok < 10);
                                $row_class = ($is_low || $is_empty) ? 'low-stock' : '';
                            ?>
                            <tr class="<?= $row_class ?>">
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['kode_obat']) ?></td>
                                <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                                <td><?= htmlspecialchars($row['kategori'] ?? '-') ?></td>
                                <td>
                                    <?= $stok ?>
                                    <?php if ($is_empty): ?>
                                        <span class="badge badge-danger">HABIS</span>
                                    <?php elseif ($is_low): ?>
                                        <span class="badge badge-danger">Rendah!</span>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 border-top pt-3">
            <div class="stats-grid d-flex gap-3 flex-wrap">
                <div class="stat-card" style="flex: 1; min-width: 150px;">
                    <div class="stat-label">Total Jenis Obat</div>
                    <div class="stat-number"><?= $total_jenis_obat ?></div>
                </div>
                <div class="stat-card" style="flex: 1; min-width: 150px;">
                    <div class="stat-label">Total Item Stok</div>
                    <div class="stat-number"><?= number_format($total_item_stok, 0, ',', '.') ?></div>
                </div>
                <div class="stat-card" style="flex: 1; min-width: 150px;">
                    <div class="stat-label">Obat Stok Rendah</div>
                    <div class="stat-number" style="color: #dc3545;"><?= $stok_rendah_count ?></div>
                </div>
                <div class="stat-card" style="flex: 1; min-width: 150px;">
                    <div class="stat-label">Obat Habis</div>
                    <div class="stat-number" style="color: #dc3545;"><?= $stok_habis_count ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
