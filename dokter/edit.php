<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

$pdo = require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM dokter WHERE id_dokter = :id");
$stmt->execute([':id' => $id]);
$dokter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dokter) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_dokter = trim($_POST['nama_dokter'] ?? '');
    $spesialisasi = trim($_POST['spesialisasi'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $jadwal_praktik = trim($_POST['jadwal_praktik'] ?? '');

    if ($nama_dokter === '' || $spesialisasi === '') {
        $error = 'Nama Dokter dan Spesialisasi wajib diisi.';
    } else {
        $updateStmt = $pdo->prepare("UPDATE dokter SET nama_dokter = :nama_dokter, spesialisasi = :spesialisasi, no_telepon = :no_telepon, jadwal_praktik = :jadwal_praktik WHERE id_dokter = :id");
        $result = $updateStmt->execute([
            ':nama_dokter' => $nama_dokter,
            ':spesialisasi' => $spesialisasi,
            ':no_telepon' => $no_telepon,
            ':jadwal_praktik' => $jadwal_praktik,
            ':id' => $id
        ]);

        if ($result) {
            header("Location: index.php?success=updated");
            exit();
        } else {
            $error = 'Gagal memperbarui data dokter.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header" style="margin-bottom: 20px;">
    <h1 class="page-title">Edit Data Dokter</h1>
</div>

<?php if (!empty($error)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($error); ?>);
        });
    </script>
<?php endif; ?>

<div class="card">
    <form method="POST" action="edit.php?id=<?= $id; ?>">
        <div class="form-group">
            <label class="form-label" for="nama_dokter">Nama Dokter <span style="color: red;">*</span></label>
            <input type="text" id="nama_dokter" name="nama_dokter" class="form-control" required value="<?= htmlspecialchars($_POST['nama_dokter'] ?? $dokter['nama_dokter']); ?>">
        </div>

        <div class="form-group">
            <label class="form-label" for="spesialisasi">Spesialisasi <span style="color: red;">*</span></label>
            <input type="text" id="spesialisasi" name="spesialisasi" class="form-control" required value="<?= htmlspecialchars($_POST['spesialisasi'] ?? $dokter['spesialisasi']); ?>">
        </div>

        <div class="form-group">
            <label class="form-label" for="no_telepon">No. Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" class="form-control" value="<?= htmlspecialchars($_POST['no_telepon'] ?? $dokter['no_telepon'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label class="form-label" for="jadwal_praktik">Jadwal Praktik</label>
            <input type="text" id="jadwal_praktik" name="jadwal_praktik" class="form-control" placeholder="Senin-Jumat, 08:00-16:00" value="<?= htmlspecialchars($_POST['jadwal_praktik'] ?? $dokter['jadwal_praktik'] ?? ''); ?>">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; display: inline-block;">Batal</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
