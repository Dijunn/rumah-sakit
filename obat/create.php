<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_obat = trim($_POST['kode_obat'] ?? '');
    $nama_obat = trim($_POST['nama_obat'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $stok = filter_var($_POST['stok'] ?? 0, FILTER_VALIDATE_INT);
    $harga = filter_var($_POST['harga'] ?? 0, FILTER_VALIDATE_FLOAT);

    if (empty($kode_obat) || empty($nama_obat) || empty($kategori) || $stok === false || $harga === false) {
        $error = 'Semua bidang wajib diisi dengan benar.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO obat (kode_obat, nama_obat, kategori, stok, harga) VALUES (:kode_obat, :nama_obat, :kategori, :stok, :harga)");
            $stmt->execute([
                ':kode_obat' => $kode_obat,
                ':nama_obat' => $nama_obat,
                ':kategori' => $kategori,
                ':stok' => $stok,
                ':harga' => $harga
            ]);
            header('Location: index.php?success=added');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Kode obat sudah digunakan, gunakan kode lain.';
            } else {
                $error = 'Terjadi kesalahan database: ' . $e->getMessage();
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header mb-4">
    <h2 class="page-title">Tambah Data Obat</h2>
</div>

<?php if (!empty($error)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($error); ?>);
        });
    </script>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="create.php">
            <div class="form-group mb-3">
                <label for="kode_obat" class="form-label">Kode Obat</label>
                <input type="text" name="kode_obat" id="kode_obat" class="form-control" value="<?= htmlspecialchars($_POST['kode_obat'] ?? '') ?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="nama_obat" class="form-label">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" class="form-control" value="<?= htmlspecialchars($_POST['nama_obat'] ?? '') ?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" name="kategori" id="kategori" class="form-control" value="<?= htmlspecialchars($_POST['kategori'] ?? '') ?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control" min="0" value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" name="harga" id="harga" class="form-control" min="0" step="100" value="<?= htmlspecialchars($_POST['harga'] ?? '0') ?>" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
