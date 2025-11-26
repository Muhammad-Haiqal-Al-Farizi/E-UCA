<?php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('mahasiswa');

if (!isset($_GET['id'])) {
    echo "ID kelas tidak ditemukan!";
    exit();
}

$id_kelas = intval($_GET['id']);
$id_mahasiswa = $_SESSION['user_id'];

// cek apakah mahasiswa telah bergabung
$cek = mysqli_query($conn, "
    SELECT * FROM pendaftaran_kelas 
    WHERE id_kelas = $id_kelas 
    AND id_mahasiswa = $id_mahasiswa
");

if (mysqli_num_rows($cek) == 0) {
    echo "<h3>Anda belum bergabung ke kelas ini.</h3>";
    exit();
}

$kelas = mysqli_query($conn, "
    SELECT k.*, u.nama_lengkap AS nama_dosen
    FROM kelas k
    JOIN users u ON k.id_dosen = u.id
    WHERE k.id = $id_kelas
");

$dataKelas = mysqli_fetch_assoc($kelas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kelas - E-UCA</title>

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

    <!-- TITLE -->
    <h2>📚 Detail Kelas</h2>

    <!-- CARD UTAMA DETAIL KELAS -->
    <div class="card">
        <div class="card-header">
            <strong><?= $dataKelas['nama_kelas']; ?></strong>
        </div>

        <div class="card-body">
            <p><strong>Dosen Pengajar:</strong> <?= $dataKelas['nama_dosen']; ?></p>
            <p><strong>Kode Kelas:</strong> <?= $dataKelas['kode_kelas']; ?></p>
            <p><strong>Deskripsi:</strong></p>
            <p><?= nl2br($dataKelas['deskripsi']); ?></p>

            <div style="margin-top:1rem;">
                <span class="badge badge-info">📅 Semester: <?= $dataKelas['semester']; ?></span>
                <span class="badge badge-success">Tahun: <?= $dataKelas['tahun_ajaran']; ?></span>
            </div>
        </div>
    </div>

    <!-- ===================== -->
    <!-- LIST MATERI -->
    <!-- ===================== -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">📄 Materi Kelas</div>

        <div class="card-body">
            <?php
            $materi = mysqli_query($conn, "SELECT * FROM materi WHERE id_kelas = $id_kelas");

            if (mysqli_num_rows($materi) > 0):
            ?>
                <div class="list-container">
                <?php while ($m = mysqli_fetch_assoc($materi)): ?>
                    <div class="list-item">
                        <h4><?= $m['judul'] ?></h4>
                        <p><?= $m['deskripsi'] ?></p>

                        <?php if ($m['file_materi']): ?>
                            <a href="../Uploads/Materi/<?= $m['file_materi']; ?>" 
                               class="btn btn-primary" target="_blank">
                               Lihat Materi
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                </div>

            <?php else: ?>
                <p class="empty-description">Tidak ada materi.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===================== -->
    <!-- LIST TUGAS -->
    <!-- ===================== -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">📝 Daftar Tugas</div>

        <div class="card-body">
            <?php
            $tugas = mysqli_query($conn, "SELECT * FROM tugas WHERE id_kelas = $id_kelas");

            if (mysqli_num_rows($tugas) > 0):
            ?>
                <div class="list-container">
                <?php while ($t = mysqli_fetch_assoc($tugas)): ?>
                    <div class="list-item">
                        <h4><?= $t['judul'] ?></h4>
                        <p><?= $t['deskripsi'] ?></p>
                        <span class="badge badge-warning">⏰ Deadline: <?= $t['deadline'] ?></span>

                        <a class="btn btn-primary" 
                           style="margin-top: .5rem;"
                           href="kumpul_tugas.php?id=<?= $t['id'] ?>">
                           Kumpulkan Tugas
                        </a>
                    </div>
                <?php endwhile; ?>
                </div>

            <?php else: ?>
                <p class="empty-description">Tidak ada tugas.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>
