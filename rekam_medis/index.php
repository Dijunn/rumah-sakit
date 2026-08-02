<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT rm.id_rekam_medis, rm.tgl_periksa, p.nama_pasien, d.nama_dokter, rm.diagnosa, pb.status_pembayaran 
        FROM rekam_medis rm 
        JOIN pasien p ON rm.id_pasien = p.id_pasien 
        JOIN dokter d ON rm.id_dokter = d.id_dokter 
        LEFT JOIN pembayaran pb ON rm.id_rekam_medis = pb.id_rekam_medis";
$params = [];

if ($search) {
    $sql .= " WHERE p.nama_pasien LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY rm.tgl_periksa DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rekam_medis = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Rekam Medis</h1>
    <a href="create.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Rekam Medis</a>
</div>

<?php if (isset($_GET['success']) && $_GET['success'] == 'added'): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('success', 'Rekam medis berhasil ditambahkan.');
        });
    </script>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 10px; max-width: 450px; margin-bottom: 1rem;">
            <input type="text" name="search" class="form-control" placeholder="Cari Nama Pasien" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 4px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;"><i class="fa-solid fa-rotate-left"></i> Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Periksa</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Diagnosa</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekam_medis)): ?>
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data rekam medis.</td>
                    </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($rekam_medis as $rm): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($rm['tgl_periksa']))) ?></td>
                            <td><?= htmlspecialchars($rm['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($rm['nama_dokter']) ?></td>
                            <td><?= htmlspecialchars($rm['diagnosa']) ?></td>
                            <td>
                                <?php if ($rm['status_pembayaran'] === 'Lunas'): ?>
                                    <span class="badge badge-success">Lunas</span>
                                <?php elseif ($rm['status_pembayaran'] === 'Belum Lunas'): ?>
                                    <span class="badge badge-danger">Belum Lunas</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Menunggu</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="detail.php?id=<?= $rm['id_rekam_medis'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-eye"></i> Detail</a>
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
