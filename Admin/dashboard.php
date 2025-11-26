<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

$success = '';
$error = '';

$adminCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'"))['total'];
$dosenCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='dosen'"))['total'];
$mahasiswaCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='mahasiswa'"))['total'];

/* Contoh hitungan kelas/tugas (ganti dengan query real bila tabel ada) */
$totalClasses = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kelas"))['total'] ?? 0;
$totalSubmits = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tugas"))['total'] ?? 0;
$totalUsers = $adminCount + $dosenCount + $mahasiswaCount;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin — E-UCA</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../Css/admin.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>
<body>
<div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar" aria-label="Sidebar navigasi">
        <a class="brand" href="dashboard.php">
            <div class="logo" aria-hidden="true">UCA</div>
            <div class="brand-text">
                <h1>Universitas Cendekia Abditama</h1>
                <small>E-UCA Admin</small>
            </div>
        </a>

        <nav class="nav" role="navigation" aria-label="Menu utama">
            <a href="dashboard.php" class="nav-item active"><span class="icon">🏠</span><span class="text">Dashboard</span></a>
            <a href="kelola_user.php" class="nav-item"><span class="icon">👥</span><span class="text">Kelola User</span></a>
            <a href="list_kelas_admin.php" class="nav-item"><span class="icon">📚</span><span class="text">Kelas</span></a>
            <a href="laporan.php" class="nav-item"><span class="icon">📊</span><span class="text">Laporan</span></a>
            <a href="settings.php" class="nav-item"><span class="icon">⚙️</span><span class="text">Pengaturan</span></a>
        </nav>

        <div class="sidebar-footer">
            <div class="divider"></div>
            <div class="muted small">Versi E-UCA • 1.0</div>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-wrap">
        <header class="topbar" role="banner">
            <div class="left">
                <button class="icon-btn" id="toggleSidebar" aria-label="Toggle sidebar">☰</button>
            </div>
            <div class="right">
                <div class="user-chip" role="button" aria-label="Profil pengguna">
                    <div class="avatar"><?php echo strtoupper(substr($_SESSION['nama_lengkap'],0,1)); ?></div>
                    <div class="user-info">
                        <div class="name"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
                        <div class="role small muted"><?php echo htmlspecialchars($_SESSION['role']); ?></div>
                    </div>
                </div>
                <a href="../logout.php" class="btn btn-ghost" style="margin-left:0.6rem">Logout</a>
            </div>
        </header>

        <main class="main">
            <!-- stats -->
            <section class="grid stats-grid">
                <div class="card stat">
                    <div class="card-header">Total Users</div>
                    <div class="value" id="totalUsers"><?php echo $totalUsers; ?></div>
                    <div class="label">Jumlah seluruh akun</div>
                </div>

                <div class="card stat">
                    <div class="card-header">Active Classes</div>
                    <div class="value" id="totalClasses"><?php echo $totalClasses; ?></div>
                    <div class="label">Kelas aktif</div>
                </div>

                <div class="card stat">
                    <div class="card-header">Tasks Submitted</div>
                    <div class="value" id="totalSubmits"><?php echo $totalSubmits; ?></div>
                    <div class="label">Tugas terkumpul</div>
                </div>
            </section>
            

            <!-- grafik pengguna -->
            <section class="card">
                <div class="card-header">Distribusi User</div>
                <div class="card-body">
                    <canvas id="userChart"
                        data-admin="<?php echo $adminCount; ?>"
                        data-dosen="<?php echo $dosenCount; ?>"
                        data-mahasiswa="<?php echo $mahasiswaCount; ?>"
                        width="400" height="250"
                        aria-label="Chart distribusi user" role="img">
                    </canvas>
                </div>
            </section>

           
<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../JS/admin.js"></script>
</body>
</html>
