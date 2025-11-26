<?php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('mahasiswa');

$id_mahasiswa = $_SESSION['user_id'];

// --- Statistik Dashboard ---
$total_kelas = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM pendaftaran_kelas WHERE id_mahasiswa = $id_mahasiswa"
))['total'];

$total_dosen = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT k.id_dosen) as total
     FROM pendaftaran_kelas pk 
     JOIN kelas k ON pk.id_kelas = k.id 
     WHERE pk.id_mahasiswa = $id_mahasiswa"
))['total'];

$total_materi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total 
     FROM materi m 
     JOIN pendaftaran_kelas pk ON m.id_kelas = pk.id_kelas
     WHERE pk.id_mahasiswa = $id_mahasiswa"
))['total'];

$total_tugas = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total 
     FROM tugas t 
     JOIN pendaftaran_kelas pk ON t.id_kelas = pk.id_kelas
     WHERE pk.id_mahasiswa = $id_mahasiswa"
))['total'];

// --- Kelas yang Diikuti ---
$kelas_result = mysqli_query($conn,
    "SELECT k.*, u.nama_lengkap AS nama_dosen
     FROM kelas k
     JOIN users u ON k.id_dosen = u.id
     JOIN pendaftaran_kelas pk ON k.id = pk.id_kelas
     WHERE pk.id_mahasiswa = '$id_mahasiswa'
     ORDER BY k.created_at DESC"
);

// =====================
// 🌟 PROSES GABUNG KELAS MENGGUNAKAN KODE
// =====================
if (isset($_POST['gabung_kode'])) {

    $kode_kelas = mysqli_real_escape_string($conn, trim($_POST['kode_kelas']));

    // Cek apakah kode kelas valid & aktif
    $cek_kelas = mysqli_query($conn,
        "SELECT id FROM kelas 
         WHERE kode_kelas = '$kode_kelas' AND status='aktif'"
    );

    if (mysqli_num_rows($cek_kelas) == 0) {
        $_SESSION['error'] = "Kode kelas tidak ditemukan atau kelas tidak aktif!";
        header("Location: dashboard.php");
        exit();
    }

    $data = mysqli_fetch_assoc($cek_kelas);
    $id_kelas = $data['id'];

    // Cek apakah mahasiswa sudah bergabung
    $cek_join = mysqli_query($conn,
        "SELECT * FROM pendaftaran_kelas 
         WHERE id_kelas='$id_kelas' AND id_mahasiswa='$id_mahasiswa'"
    );

    if (mysqli_num_rows($cek_join) > 0) {
        $_SESSION['error'] = "Anda sudah bergabung pada kelas ini!";
        header("Location: dashboard.php");
        exit();
    }

    // Insert join kelas
    mysqli_query($conn,
        "INSERT INTO pendaftaran_kelas (id_mahasiswa, id_kelas)
         VALUES ('$id_mahasiswa', '$id_kelas')"
    );

    $_SESSION['success'] = "Berhasil bergabung ke kelas!";
    header("Location: dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - E-UCA</title>

    <link rel="stylesheet" href="../Css/style.css">
    <link rel="stylesheet" href="../Css/uca-theme.css">
    <link rel="stylesheet" href="../Css/components.css">
    <link rel="stylesheet" href="../Css/mahasiswa.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">E-UCA Mahasiswa</a>
        <div class="navbar-menu">
            <a href="dashboard.php">Dashboard</a>

            <div class="user-info">
                <span>👤 <?= $_SESSION['nama_lengkap'] ?></span>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">

        <h2>Dashboard Mahasiswa</h2>

        <!-- Alert -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-number"><?= $total_kelas ?></div>
                <div class="stat-label">Kelas Diikuti</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👨‍🏫</div>
                <div class="stat-number"><?= $total_dosen ?></div>
                <div class="stat-label">Jumlah Dosen</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-number"><?= $total_materi ?></div>
                <div class="stat-label">Materi Tersedia</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-number"><?= $total_tugas ?></div>
                <div class="stat-label">Tugas Masuk</div>
            </div>
        </div>

        <!-- Kelas Saya -->
        <div class="card">
            <div class="card-header">📚 Kelas yang Kamu Ikuti</div>

            <div class="card-body">
                <?php if(mysqli_num_rows($kelas_result) > 0): ?>

                    <div class="kelas-grid">
                        <?php 
                        $icons = ['💻','📘','🧠','📐','🎨','🌐','📊','⚡'];
                        $i = 0;
                        while($row = mysqli_fetch_assoc($kelas_result)): ?>
                        
                        <div class="kelas-card" onclick="location.href='detail_kelas.php?id=<?= $row['id'] ?>'">
                            <div class="kelas-card-content">

                                <div class="kelas-badge"><?= $icons[$i++ % count($icons)] ?></div>

                                <h3 class="kelas-name"><?= $row['nama_kelas'] ?></h3>

                                <p class="kelas-dosen"><strong>Dosen:</strong> <?= $row['nama_dosen'] ?></p>

                                <div class="kelas-footer">
                                    <span class="badge badge-info">📅 <?= $row['semester'] ?> - <?= $row['tahun_ajaran'] ?></span>
                                    <span class="badge <?= $row['status']=='aktif'?'badge-success':'badge-danger' ?>">
                                        <?= $row['status']=='aktif'?'Aktif':'Nonaktif' ?>
                                    </span>
                                </div>

                            </div>
                        </div>

                        <?php endwhile; ?>
                    </div>

                <?php else: ?>

                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h3 class="empty-title">Belum Ada Kelas</h3>
                        <p class="empty-description">Gabung kelas menggunakan kode di bawah</p>
                    </div>

                <?php endif; ?>
            </div>
        </div>

        <!-- ========================= -->
        <!-- 🎯 GABUNG KELAS VIA KODE -->
        <!-- ========================= -->
        <h3 style="margin-top:2rem;">Gabung Kelas Menggunakan Kode</h3>

        <div class="join-kelas-section">
            <form method="POST" class="join-kelas-form">

                <div class="kode-input-wrapper">
                    <input type="text" 
                           name="kode_kelas"
                           class="kode-input"
                           placeholder="Masukkan kode kelas..."
                           required>
                </div>

                <button name="gabung_kode" class="btn-join">Gabung</button>
            </form>
        </div>

    </div>

</body>
</html>
