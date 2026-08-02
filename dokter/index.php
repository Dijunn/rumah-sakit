<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

$pdo = require __DIR__ . '/../config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM dokter WHERE nama_dokter LIKE :search OR spesialisasi LIKE :search ORDER BY id_dokter DESC");
    $stmt->execute([':search' => "%{$search}%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM dokter ORDER BY id_dokter DESC");
}
$dokter_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="page-title">Data Dokter</h1>
    <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Dokter</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <?php
    $msg = 'Operasi berhasil.';
    if ($_GET['success'] === 'added') {
        $msg = 'Data dokter berhasil ditambahkan.';
    } elseif ($_GET['success'] === 'updated') {
        $msg = 'Data dokter berhasil diperbarui.';
    } elseif ($_GET['success'] === 'deleted') {
        $msg = 'Data dokter berhasil dihapus.';
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('success', <?= json_encode($msg); ?>);
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <?php
    $errMsg = 'Terjadi kesalahan saat memproses data.';
    if ($_GET['error'] === 'has_relations') {
        $errMsg = 'Gagal menghapus! Data dokter masih terhubung dengan rekam medis.';
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($errMsg); ?>);
        });
    </script>
<?php endif; ?>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="index.php" style="display: flex; gap: 10px; max-width: 450px;">
        <input type="text" name="search" class="form-control" placeholder="Cari nama dokter atau spesialisasi..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary" style="white-space: nowrap;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <?php if ($search !== ''): ?>
            <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: white; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; padding: 8px 16px; border-radius: 4px; gap: 5px; white-space: nowrap;"><i class="fa-solid fa-rotate-left"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. Telepon</th>
                    <th>Jadwal Praktik</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($dokter_list) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($dokter_list as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                            <td><?= htmlspecialchars($row['spesialisasi']); ?></td>
                            <td><?= htmlspecialchars($row['no_telepon'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['jadwal_praktik'] ?? '-'); ?></td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="edit.php?id=<?= $row['id_dokter']; ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a href="delete.php?id=<?= $row['id_dokter']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data dokter ini?');"><i class="fa-solid fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #6c757d; padding: 20px;">Belum ada data dokter</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
