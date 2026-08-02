<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM pasien WHERE nama_pasien LIKE :search OR no_rm LIKE :search ORDER BY created_at DESC");
    $stmt->execute(['search' => "%{$search}%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM pasien ORDER BY created_at DESC");
    $stmt->execute();
}
$pasienList = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="page-title">Data Pasien</h1>
    <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Pasien</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <?php
    $msg = 'Operasi berhasil.';
    if ($_GET['success'] === 'added') {
        $msg = 'Data pasien berhasil ditambahkan.';
    } elseif ($_GET['success'] === 'updated') {
        $msg = 'Data pasien berhasil diperbarui.';
    } elseif ($_GET['success'] === 'deleted') {
        $msg = 'Data pasien berhasil dihapus.';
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

<div class="card">
    <div style="margin-bottom: 15px;">
        <form action="index.php" method="GET" style="display: flex; gap: 10px; max-width: 450px;">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama pasien atau No. RM..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 4px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;"><i class="fa-solid fa-rotate-left"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. RM</th>
                <th>Nama Pasien</th>
                <th>Tgl Lahir</th>
                <th>Jenis Kelamin</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pasienList)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data pasien</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($pasienList as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['no_rm']) ?></td>
                        <td><?= htmlspecialchars($p['nama_pasien']) ?></td>
                        <td><?= !empty($p['tgl_lahir']) ? date('d-m-Y', strtotime($p['tgl_lahir'])) : '-' ?></td>
                        <td>
                            <?php
                            if ($p['jenis_kelamin'] === 'L') {
                                echo 'Laki-laki';
                            } elseif ($p['jenis_kelamin'] === 'P') {
                                echo 'Perempuan';
                            } else {
                                echo htmlspecialchars($p['jenis_kelamin']);
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($p['no_telepon'] ?? '-') ?></td>
                        <td>
                            <a href="edit.php?id=<?= $p['id_pasien'] ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                            <a href="delete.php?id=<?= $p['id_pasien'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
