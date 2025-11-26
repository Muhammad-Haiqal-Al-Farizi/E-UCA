<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

$success = '';
$error = '';

// Hitung user untuk chart stats (opsional)
$adminCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'"))['total'];
$dosenCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='dosen'"))['total'];
$mahasiswaCount = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='mahasiswa'"))['total'];

// Ambil semua kelas
$query = "SELECT k.id, k.kode_kelas, k.nama_kelas, u.nama_lengkap AS dosen
          FROM kelas k
          JOIN users u ON k.id_dosen = u.id
          ORDER BY k.id ASC";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Daftar Kelas — E-UCA Admin</title>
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
            <a href="dashboard.php" class="nav-item"><span class="icon">🏠</span><span class="text">Dashboard</span></a>
            <a href="kelola_user.php" class="nav-item"><span class="icon">👥</span><span class="text">Kelola User</span></a>
            <a href="list_kelas_admin.php" class="nav-item active"><span class="icon">📚</span><span class="text">Kelas</span></a>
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
            <h2>Daftar Kelas</h2>
            <section class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Kelas</th>
                            <th>Nama Kelas</th>
                            <th>Dosen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($kelas = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($kelas['kode_kelas']); ?></td>
                            <td><?php echo htmlspecialchars($kelas['nama_kelas']); ?></td>
                            <td><?php echo htmlspecialchars($kelas['dosen']); ?></td>
                            <td>
                                <a href="detail_kelas_admin.php?id=<?php echo $kelas['id']; ?>" class="btn btn-small">Detail</a>
                                <a href="edit_kelas.php?id=<?php echo $kelas['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                                <a href="hapus_kelas.php?id=<?php echo $kelas['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Hapus kelas ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</div>

<!-- JS -->
<script src="../JS/admin.js"></script>
</body>
</html>
