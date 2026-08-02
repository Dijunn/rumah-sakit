<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tgl_periksa = $_POST['tgl_periksa'] ?: date('Y-m-d H:i:s');
    $keluhan = $_POST['keluhan'];
    $diagnosa = $_POST['diagnosa'];
    $biaya_dokter = $_POST['biaya_dokter'];
    
    $obat_ids = $_POST['id_obat'] ?? [];
    $jumlahs = $_POST['jumlah'] ?? [];
    $aturans = $_POST['aturan_pakai'] ?? [];

    try {
        $pdo->beginTransaction();

        // 1. Insert rekam_medis
        $stmtRM = $pdo->prepare("INSERT INTO rekam_medis (id_pasien, id_dokter, tgl_periksa, keluhan, diagnosa, biaya_dokter) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtRM->execute([$id_pasien, $id_dokter, $tgl_periksa, $keluhan, $diagnosa, $biaya_dokter]);
        $id_rekam_medis = $pdo->lastInsertId();

        $total_resep = 0;

        // 2. Insert resep_detail & Update obat stok
        if (!empty($obat_ids)) {
            $stmtObat = $pdo->prepare("SELECT stok, harga FROM obat WHERE id_obat = ?");
            $stmtUpdateStok = $pdo->prepare("UPDATE obat SET stok = stok - ? WHERE id_obat = ?");
            $stmtResep = $pdo->prepare("INSERT INTO resep_detail (id_rekam_medis, id_obat, jumlah, aturan_pakai, subtotal) VALUES (?, ?, ?, ?, ?)");

            foreach ($obat_ids as $key => $id_obat) {
                if (empty($id_obat)) continue;
                $jumlah = $jumlahs[$key];
                $aturan = $aturans[$key];

                $stmtObat->execute([$id_obat]);
                $obatData = $stmtObat->fetch(PDO::FETCH_ASSOC);
                
                if (!$obatData || $obatData['stok'] < $jumlah) {
                    throw new Exception("Stok obat tidak mencukupi untuk item ke-" . ($key + 1));
                }

                $subtotal = $jumlah * $obatData['harga'];
                $total_resep += $subtotal;

                $stmtResep->execute([$id_rekam_medis, $id_obat, $jumlah, $aturan, $subtotal]);
                $stmtUpdateStok->execute([$jumlah, $id_obat]);
            }
        }

        $total_bayar = $biaya_dokter + $total_resep;

        // 3. Insert pembayaran
        // Generate no_pembayaran
        $stmtNextId = $pdo->query("SELECT MAX(id_pembayaran) as max_id FROM pembayaran");
        $next_id_data = $stmtNextId->fetch(PDO::FETCH_ASSOC);
        $next_id = ($next_id_data['max_id'] ?? 0) + 1;
        $no_pembayaran = 'INV-' . date('Ymd') . '-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);

        $stmtPembayaran = $pdo->prepare("INSERT INTO pembayaran (no_pembayaran, id_rekam_medis, total_bayar, status_pembayaran, tgl_pembayaran) VALUES (?, ?, ?, 'Belum Lunas', NULL)");
        $stmtPembayaran->execute([$no_pembayaran, $id_rekam_medis, $total_bayar]);

        $pdo->commit();
        header("Location: index.php?success=added");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Fetch master data
$pasienList = $pdo->query("SELECT id_pasien, no_rm, nama_pasien FROM pasien ORDER BY nama_pasien ASC")->fetchAll(PDO::FETCH_ASSOC);
$dokterList = $pdo->query("SELECT id_dokter, nama_dokter, spesialisasi FROM dokter ORDER BY nama_dokter ASC")->fetchAll(PDO::FETCH_ASSOC);
$obatList = $pdo->query("SELECT id_obat, nama_obat, stok FROM obat WHERE stok > 0 ORDER BY nama_obat ASC")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="page-header mb-4">
    <h1 class="page-title">Tambah Rekam Medis</h1>
</div>

<?php if ($error): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('error', <?= json_encode($error); ?>);
        });
    </script>
<?php endif; ?>

<form method="POST" action="">
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Informasi Pemeriksaan</h4>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Pasien *</label>
                        <select name="id_pasien" class="form-control" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php foreach ($pasienList as $p): ?>
                                <option value="<?= $p['id_pasien'] ?>"><?= htmlspecialchars($p['no_rm'] . ' - ' . $p['nama_pasien']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Dokter *</label>
                        <select name="id_dokter" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php foreach ($dokterList as $d): ?>
                                <option value="<?= $d['id_dokter'] ?>"><?= htmlspecialchars($d['nama_dokter'] . ' - ' . $d['spesialisasi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Tanggal Periksa</label>
                        <input type="datetime-local" name="tgl_periksa" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Keluhan *</label>
                        <textarea name="keluhan" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Diagnosa *</label>
                        <textarea name="diagnosa" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Biaya Dokter (Rp) *</label>
                        <input type="number" name="biaya_dokter" class="form-control" min="0" step="1000" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Resep Obat</h4>
                    <button type="button" id="btn-tambah-obat" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> Tambah Obat</button>
                </div>
                <div class="card-body">
                    <div id="resep-container">
                        <!-- Dynamic rows will go here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 mb-5">
        <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
        <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
    </div>
</form>

<!-- Template for JS -->
<template id="row-obat-template">
    <div class="obat-row row mb-3 align-items-center border-bottom pb-3">
        <div class="col-md-5 form-group">
            <label class="form-label">Obat</label>
            <select name="id_obat[]" class="form-control" required>
                <option value="">-- Pilih Obat --</option>
                <?php foreach ($obatList as $o): ?>
                    <option value="<?= $o['id_obat'] ?>"><?= htmlspecialchars($o['nama_obat'] . ' (Stok: ' . $o['stok'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 form-group">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah[]" class="form-control" min="1" required>
        </div>
        <div class="col-md-4 form-group">
            <label class="form-label">Aturan Pakai</label>
            <input type="text" name="aturan_pakai[]" class="form-control" placeholder="e.g. 3x1 sesudah makan" required>
        </div>
        <div class="col-md-1 mt-4">
            <button type="button" class="btn btn-danger btn-sm btn-hapus-obat">&times;</button>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('resep-container');
    const btnTambah = document.getElementById('btn-tambah-obat');
    const template = document.getElementById('row-obat-template');

    btnTambah.addEventListener('click', function() {
        const clone = template.content.cloneNode(true);
        container.appendChild(clone);
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-hapus-obat')) {
            e.target.closest('.obat-row').remove();
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
