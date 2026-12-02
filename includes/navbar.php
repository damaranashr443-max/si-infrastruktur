<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<nav class="navbar navbar-expand-lg navbar-dark navbar-modern sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            <span class="brand-badge">
                <i class="bi bi-buildings-fill text-white fs-5"></i>
            </span>
            <div class="lh-1">
                <span class="d-block fs-6">SIM-INFRA</span>
                <small class="text-info fw-normal" style="font-size: 0.7rem;">Kelompok 2 • FTII</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= ($halaman_aktif == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-cpu"></i> Data Aset
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($halaman_aktif == 'lokasi.php') ? 'active' : ''; ?>" href="lokasi.php">
                        <i class="bi bi-geo-alt"></i> Data Lokasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($halaman_aktif == 'maintenance.php') ? 'active' : ''; ?>" href="maintenance.php">
                        <i class="bi bi-tools"></i> Laporan Maintenance
                    </a>
                </li>
            </ul>

<div class="d-flex align-items-center gap-2">
                <div class="user-pill text-white d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle text-info"></i>
                    <span><?= htmlspecialchars($_SESSION['nama']); ?></span>
                    <span class="badge bg-primary rounded-pill" style="font-size: 0.65rem;"><?= strtoupper($_SESSION['role']); ?></span>
                </div>
                <a href="logout.php" class="btn btn-danger btn-sm rounded-pill px-3 d-flex align-items-center gap-1 fw-semibold shadow-sm" onclick="return confirm('Yakin ingin keluar dan mengakhiri sesi?')" title="Keluar ke Halaman Login">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </nav>