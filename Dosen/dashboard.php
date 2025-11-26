<?php
// Dosen/dashboard.php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('dosen');

$id_dosen = $_SESSION['user_id'];

// Ambil statistik
$query_kelas = "SELECT COUNT(*) as total FROM kelas WHERE id_dosen = $id_dosen";
$total_kelas = mysqli_fetch_assoc(mysqli_query($conn, $query_kelas))['total'];

$query_mahasiswa = "SELECT COUNT(DISTINCT pk.id_mahasiswa) as total 
                    FROM pendaftaran_kelas pk 
                    JOIN kelas k ON pk.id_kelas = k.id 
                    WHERE k.id_dosen = $id_dosen";
$total_mahasiswa = mysqli_fetch_assoc(mysqli_query($conn, $query_mahasiswa))['total'];

$query_tugas = "SELECT COUNT(*) as total FROM tugas t 
                JOIN kelas k ON t.id_kelas = k.id 
                WHERE k.id_dosen = $id_dosen";
$total_tugas = mysqli_fetch_assoc(mysqli_query($conn, $query_tugas))['total'];

$query_materi = "SELECT COUNT(*) as total FROM materi m 
                 JOIN kelas k ON m.id_kelas = k.id 
                 WHERE k.id_dosen = $id_dosen";
$total_materi = mysqli_fetch_assoc(mysqli_query($conn, $query_materi))['total'];

// Ambil daftar kelas
$query_kelas_list = "SELECT k.*, COUNT(pk.id_mahasiswa) as jumlah_mahasiswa 
                     FROM kelas k 
                     LEFT JOIN pendaftaran_kelas pk ON k.id = pk.id_kelas 
                     WHERE k.id_dosen = $id_dosen 
                     GROUP BY k.id 
                     ORDER BY k.created_at DESC";
$result_kelas = mysqli_query($conn, $query_kelas_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - E-UCA</title>
    <link rel="stylesheet" href="../Css/style.css">
    <link rel="stylesheet" href="../Css/dosen.css">
    <link rel="stylesheet" href="../Css/uca-theme.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">E-UCA Dosen</a>
        <div class="navbar-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="kelas_saya.php">Kelas Saya</a>
            <div class="user-info">
                <span>👤 <?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../logout.php" class="btn btn-danger" style="padding: 0.5rem 1rem;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Dashboard Dosen</h2>
        
        <!-- Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-number"><?php echo $total_kelas; ?></div>
                <div class="stat-label">Total Kelas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-number"><?php echo $total_mahasiswa; ?></div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-number"><?php echo $total_materi; ?></div>
                <div class="stat-label">Total Materi</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-number"><?php echo $total_tugas; ?></div>
                <div class="stat-label">Total Tugas</div>
            </div>
        </div>

        <!-- Tombol Tambah Kelas -->
        <div style="margin-bottom: 1.5rem;">
            <a href="tambah_kelas.php" class="btn btn-primary">
                ➕ Buat Kelas Baru
            </a>
        </div>

        <!-- Daftar Kelas -->
        <div class="card">
            <div class="card-header">
                📚 Kelas Saya
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result_kelas) > 0): ?>
                    <div class="kelas-grid">
                        <?php 
                        $icons = ['💻', '📊', '🔬', '📐', '🎨', '📚', '🌐', '⚡'];
                        $icon_index = 0;
                        while ($kelas = mysqli_fetch_assoc($result_kelas)): 
                        ?>
                            <div class="kelas-card" onclick="window.location.href='detail_kelas.php?id=<?php echo $kelas['id']; ?>'">
                                <div class="kelas-card-content">
                                    <div class="kelas-badge">
                                        <?php echo $icons[$icon_index++ % count($icons)]; ?>
                                    </div>
                                    <h3 style="margin: 0 0 0.5rem 0; color: var(--uca-dark);">
                                        <?php echo $kelas['nama_kelas']; ?>
                                    </h3>
                                    <p style="color: #666; font-size: 0.9rem; margin: 0 0 1rem 0;">
                                        <strong>Kode:</strong> <?php echo $kelas['kode_kelas']; ?>
                                    </p>
                                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 1rem;">
                                        <span class="badge badge-info">
                                            👨‍🎓 <?php echo $kelas['jumlah_mahasiswa']; ?> Mahasiswa
                                        </span>
                                        <span class="badge <?php echo $kelas['status'] == 'aktif' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $kelas['status'] == 'aktif' ? '✅' : '⛔'; ?> 
                                            <?php echo ucfirst($kelas['status']); ?>
                                        </span>
                                    </div>
                                    <p style="margin: 1rem 0 0 0; padding-top: 1rem; border-top: 1px solid #e0e0e0; color: #999; font-size: 0.85rem;">
                                        📅 <?php echo $kelas['semester']; ?> - <?php echo $kelas['tahun_ajaran']; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h3 class="empty-title">Belum Ada Kelas</h3>
                        <p class="empty-description">
                            Mulai dengan membuat kelas pertama Anda
                        </p>
                        <a href="tambah_kelas.php" class="btn btn-primary" style="margin-top: 1rem;">
                            ➕ Buat Kelas Baru
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Info -->
        <div style="margin-top: 2rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-sm); border-left: 4px solid var(--uca-primary);">
                    <h4 style="margin: 0 0 0.5rem 0; color: var(--uca-primary);">💡 Tips</h4>
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        Berikan kode kelas kepada mahasiswa agar mereka dapat bergabung ke kelas Anda.
                    </p>
                </div>
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-sm); border-left: 4px solid var(--uca-secondary);">
                    <h4 style="margin: 0 0 0.5rem 0; color: var(--uca-secondary);">📊 Aktivitas</h4>
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        <?php 
                        $pending_tugas = mysqli_fetch_assoc(mysqli_query($conn, 
                            "SELECT COUNT(*) as total FROM pengumpulan_tugas pt 
                             JOIN tugas t ON pt.id_tugas = t.id 
                             JOIN kelas k ON t.id_kelas = k.id 
                             WHERE k.id_dosen = $id_dosen AND pt.status = 'dikumpulkan'"))['total'];
                        echo $pending_tugas > 0 ? "Ada $pending_tugas tugas yang perlu dinilai" : "Semua tugas sudah dinilai";
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="../JS/script.js"></script>
    <script src="../JS/dosen.js"></script>
</body>
</html>