<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine dynamic base URL if not already defined
if (!isset($base_url)) {
    if (file_exists('assets/css/style.css')) {
        $base_url = './';
    } elseif (file_exists('../assets/css/style.css')) {
        $base_url = '../';
    } elseif (file_exists('../../assets/css/style.css')) {
        $base_url = '../../';
    } else {
        $base_url = './';
    }
}

// Authentication check
if (!isset($_SESSION['user'])) {
    header('Location: ' . $base_url . 'login.php');
    exit;
}

$user_role = $_SESSION['user']['role'] ?? 'admin';

// Permission check for Pimpinan role
$current_script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
if ($user_role === 'pimpinan') {
    $current_file = basename($current_script);
    $is_in_laporan = (strpos($current_script, '/laporan/') !== false);
    $is_index = ($current_file === 'index.php' && strpos($current_script, '/pasien/') === false && strpos($current_script, '/dokter/') === false && strpos($current_script, '/obat/') === false && strpos($current_script, '/rekam_medis/') === false && strpos($current_script, '/pembayaran/') === false);

    if (!$is_index && !$is_in_laporan && $current_file !== 'logout.php') {
        header('Location: ' . $base_url . 'index.php');
        exit;
    }
}

// Active link helper function
if (!function_exists('is_active')) {
    function is_active($path, $current_script) {
        if ($path === 'index.php') {
            return (basename($current_script) === 'index.php' && strpos($current_script, '/laporan/') === false && strpos($current_script, '/pasien/') === false && strpos($current_script, '/dokter/') === false && strpos($current_script, '/obat/') === false && strpos($current_script, '/rekam_medis/') === false && strpos($current_script, '/pembayaran/') === false);
        }
        return strpos($current_script, $path) !== false;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMRS - Sistem Informasi Rumah Sakit</title>
    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/style.css">
</head>
<body>
<div class="app-container">
    <!-- Sidebar Overlay for mobile -->
    <div class="sidebar-overlay"></div>

    <!-- Fixed Left Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-logo"><i class="fa-solid fa-hospital"></i></span>
            <div class="sidebar-brand">
                SIMRS
                <span class="subtitle">Sistem Info Rumah Sakit</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label"> Utama</div>
            <a href="<?= $base_url; ?>index.php" class="nav-item <?= is_active('index.php', $current_script) ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fa-solid fa-chart-pie"></i></span> Dashboard
            </a>

            <?php if ($user_role !== 'pimpinan'): ?>
                <div class="nav-section-label"> Master Data</div>
                <a href="<?= $base_url; ?>pasien/" class="nav-item <?= is_active('/pasien/', $current_script) ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fa-solid fa-hospital-user"></i></span> Data Pasien
                </a>
                <a href="<?= $base_url; ?>dokter/" class="nav-item <?= is_active('/dokter/', $current_script) ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fa-solid fa-user-doctor"></i></span> Data Dokter
                </a>
                <a href="<?= $base_url; ?>obat/" class="nav-item <?= is_active('/obat/', $current_script) ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fa-solid fa-pills"></i></span> Data Obat
                </a>

                <div class="nav-section-label"> Pelayanan & Kasir</div>
                <a href="<?= $base_url; ?>rekam_medis/" class="nav-item <?= is_active('/rekam_medis/', $current_script) ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fa-solid fa-file-medical"></i></span> Rekam Medis
                </a>
                <a href="<?= $base_url; ?>pembayaran/" class="nav-item <?= is_active('/pembayaran/', $current_script) ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span> Pembayaran
                </a>
            <?php endif; ?>

            <div class="nav-section-label"> Laporan</div>
            <a href="<?= $base_url; ?>laporan/laporan_pasien.php" class="nav-item <?= is_active('laporan_pasien.php', $current_script) ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fa-solid fa-users"></i></span> Lap. Pasien
            </a>
            <a href="<?= $base_url; ?>laporan/laporan_stok.php" class="nav-item <?= is_active('laporan_stok.php', $current_script) ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></span> Lap. Stok Obat
            </a>
            <a href="<?= $base_url; ?>laporan/laporan_pembayaran.php" class="nav-item <?= is_active('laporan_pembayaran.php', $current_script) ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span> Lap. Pembayaran
            </a>

            <div class="nav-section-label"> Akun</div>
            <a href="<?= $base_url; ?>logout.php" class="nav-item">
                <span class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></span> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Top Bar Header -->
        <header class="top-bar">
            <div class="top-bar-left">
                <button type="button" class="mobile-toggle" id="sidebar-toggle" aria-label="Toggle Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
            
            <div class="top-bar-user">
                <?php 
                $user_fullname = $_SESSION['user']['nama_lengkap'] ?? $_SESSION['user']['username'] ?? 'User';
                $user_role = $_SESSION['user']['role'] ?? 'Administrator';
                $initial = strtoupper(substr($user_fullname, 0, 1));
                ?>
                <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
                <div class="user-info">
                    <span class="user-name"><?= htmlspecialchars($user_fullname); ?></span>
                    <span class="user-role"><?= htmlspecialchars($user_role); ?></span>
                </div>
            </div>
        </header>

        <!-- Page Content Wrapper -->
        <div class="content-wrapper">
