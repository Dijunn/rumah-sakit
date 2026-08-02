<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$pdo = require __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch Rekam Medis
$stmtRM = $pdo->prepare("SELECT rm.*, p.nama_pasien, p.no_rm, d.nama_dokter, d.spesialisasi 
                        FROM rekam_medis rm 
                        JOIN pasien p ON rm.id_pasien = p.id_pasien 
                        JOIN dokter d ON rm.id_dokter = d.id_dokter 
                        WHERE rm.id_rekam_medis = ?");
$stmtRM->execute([$id]);
$rm = $stmtRM->fetch(PDO::FETCH_ASSOC);

if (!$rm) {
    header('Location: index.php');
    exit;
}

// Fetch Resep
$stmtResep = $pdo->prepare("SELECT rd.*, o.nama_obat 
                           FROM resep_detail rd 
                           JOIN obat o ON rd.id_obat = o.id_obat 
                           WHERE rd.id_rekam_medis = ?");
$stmtResep->execute([$id]);
$resep = $stmtResep->fetchAll(PDO::FETCH_ASSOC);

// Fetch Pembayaran
$stmtBayar = $pdo->prepare("SELECT * FROM pembayaran WHERE id_rekam_medis = ?");
$stmtBayar->execute([$id]);
$bayar = $stmtBayar->fetch(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Rekam Medis</h1>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Informasi Pemeriksaan</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tanggal Periksa</th>
                        <td>: <?= htmlspecialchars(date('d-m-Y H:i', strtotime($rm['tgl_periksa']))) ?></td>
                    </tr>
                    <tr>
                        <th>Pasien</th>
                        <td>: <?= htmlspecialchars($rm['no_rm'] . ' - ' . $rm['nama_pasien']) ?></td>
                    </tr>
                    <tr>
                        <th>Dokter</th>
                        <td>: <?= htmlspecialchars($rm['nama_dokter'] . ' - ' . $rm['spesialisasi']) ?></td>
                    </tr>
                    <tr>
                        <th>Keluhan</th>
                        <td>: <?= nl2br(htmlspecialchars($rm['keluhan'])) ?></td>
                    </tr>
                    <tr>
                        <th>Diagnosa</th>
                        <td>: <?= nl2br(htmlspecialchars($rm['diagnosa'])) ?></td>
                    </tr>
                    <tr>
                        <th>Biaya Dokter</th>
                        <td>: Rp <?= number_format($rm['biaya_dokter'], 0, ',', '.') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Resep Obat</h4>
            </div>
            <div class="card-body">
                <?php if (empty($resep)): ?>
                    <p>Tidak ada resep obat.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Obat</th>
                                    <th>Jumlah</th>
                                    <th>Aturan Pakai</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; $total_resep=0; foreach ($resep as $r): ?>
                                <?php $total_resep += $r['subtotal']; ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($r['nama_obat']) ?></td>
                                    <td><?= htmlspecialchars($r['jumlah']) ?></td>
                                    <td><?= htmlspecialchars($r['aturan_pakai']) ?></td>
                                    <td>Rp <?= number_format($r['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Total Biaya Obat</th>
                                    <th>Rp <?= number_format($total_resep, 0, ',', '.') ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($bayar): ?>
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Info Pembayaran</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">No Pembayaran</th>
                        <td>: <?= htmlspecialchars($bayar['no_pembayaran']) ?></td>
                    </tr>
                    <tr>
                        <th>Total Bayar</th>
                        <td>: Rp <?= number_format($bayar['total_bayar'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>: 
                            <?php if ($bayar['status_pembayaran'] === 'Lunas'): ?>
                                <span class="badge badge-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Belum Lunas</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Tgl Pembayaran</th>
                        <td>: <?= $bayar['tgl_pembayaran'] ? htmlspecialchars(date('d-m-Y H:i', strtotime($bayar['tgl_pembayaran']))) : '-' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
