<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$error = '';
$nama_pasien = '';
$tgl_lahir = '';
$jenis_kelamin = '';
$alamat = '';
$no_telepon = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pasien = trim($_POST['nama_pasien'] ?? '');
    $tgl_lahir = trim($_POST['tgl_lahir'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');

    if (empty($nama_pasien) || empty($tgl_lahir) || empty($jenis_kelamin)) {
        $error = 'Harap isi semua kolom yang wajib diisi!';
    } else {
        try {
            // Auto generate No. RM (RM-XXXX)
            $stmtMax = $pdo->query("SELECT MAX(CAST(SUBSTRING(no_rm, 4) AS UNSIGNED)) as max_num FROM pasien WHERE no_rm LIKE 'RM-%'");
            $maxNum = $stmtMax ? $stmtMax->fetchColumn() : 0;
            $nextNum = ($maxNum ? (int)$maxNum : 0) + 1;
            
            do {
                $no_rm = 'RM-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
                $chk = $pdo->prepare("SELECT COUNT(*) FROM pasien WHERE no_rm = ?");
                $chk->execute([$no_rm]);
                if ($chk->fetchColumn() > 0) {
                    $nextNum++;
                } else {
                    break;
                }
            } while (true);

            $stmt = $pdo->prepare("INSERT INTO pasien (no_rm, nama_pasien, tgl_lahir, jenis_kelamin, alamat, no_telepon, created_at) VALUES (:no_rm, :nama_pasien, :tgl_lahir, :jenis_kelamin, :alamat, :no_telepon, NOW())");
            $stmt->execute([
                'no_rm' => $no_rm,
                'nama_pasien' => $nama_pasien,
                'tgl_lahir' => $tgl_lahir,
                'jenis_kelamin' => $jenis_kelamin,
                'alamat' => $alamat,
                'no_telepon' => $no_telepon
            ]);

            header('Location: index.php?success=added');
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan data pasien: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Tambah Data Pasien</h1>
</div>

<?php if (!empty($error)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($error); ?>);
        });
    </script>
<?php endif; ?>

<div class="card">
    <form action="create.php" method="POST">
        <div class="form-group">
            <label class="form-label" for="nama_pasien">Nama Pasien <span style="color: red;">*</span></label>
            <input type="text" id="nama_pasien" name="nama_pasien" class="form-control" value="<?= htmlspecialchars($nama_pasien) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="tgl_lahir">Tanggal Lahir <span style="color: red;">*</span></label>
            <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control" value="<?= htmlspecialchars($tgl_lahir) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span style="color: red;">*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L" <?= $jenis_kelamin === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= $jenis_kelamin === 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="3"><?= htmlspecialchars($alamat) ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="no_telepon">No. Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" class="form-control" value="<?= htmlspecialchars($no_telepon) ?>">
        </div>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
            <a href="index.php" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 4px; display: inline-flex; align-items: center; gap: 5px;"><i class="fa-solid fa-arrow-left"></i> Batal</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
