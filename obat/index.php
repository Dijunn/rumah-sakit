<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM obat WHERE nama_obat LIKE :search OR kode_obat LIKE :search ORDER BY id_obat DESC");
    $stmt->execute([':search' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM obat ORDER BY id_obat DESC");
}

$obat_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Data Obat</h2>
    <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Obat</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <?php
    $msg = 'Operasi berhasil!';
    if ($_GET['success'] === 'added') {
        $msg = 'Data obat berhasil ditambahkan!';
    } elseif ($_GET['success'] === 'updated') {
        $msg = 'Data obat berhasil diperbarui!';
    } elseif ($_GET['success'] === 'deleted') {
        $msg = 'Data obat berhasil dihapus!';
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('success', <?= json_encode($msg); ?>);
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($_GET['error']); ?>);
        });
    </script>
<?php endif; ?>

<div class="card mb-4">
    <div style="margin-bottom: 15px;">
        <form method="GET" action="index.php" style="display: flex; gap: 10px; max-width: 450px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode obat..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 4px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;"><i class="fa-solid fa-rotate-left"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Obat</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($obat_list)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($obat_list as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($item['kode_obat']) ?></td>
                                <td><?= htmlspecialchars($item['nama_obat']) ?></td>
                                <td><?= htmlspecialchars($item['kategori']) ?></td>
                                <td>
                                    <?= htmlspecialchars($item['stok']) ?>
                                    <?php if ($item['stok'] < 10): ?>
                                        <span class="badge badge-danger low-stock">Stok Rendah</span>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $item['id_obat'] ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    <a href="delete.php?id=<?= $item['id_obat'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data obat ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data obat</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
