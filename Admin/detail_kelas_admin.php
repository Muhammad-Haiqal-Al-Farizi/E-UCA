<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

if(!isset($_GET['id']) || empty($_GET['id'])){
    die('ID Kelas tidak ditemukan.');
}

$id_kelas = (int)$_GET['id'];

// Ambil data kelas
$queryKelas = "SELECT k.*, u.nama_lengkap AS dosen FROM kelas k JOIN users u ON k.id_dosen = u.id WHERE k.id = $id_kelas";
$resultKelas = mysqli_query($conn, $queryKelas);
$kelas = mysqli_fetch_assoc($resultKelas);
if(!$kelas){
    die('Kelas tidak ditemukan.');
}

// Ambil mahasiswa yang terdaftar
$queryMahasiswa = "SELECT u.id, u.nama_lengkap, u.email 
                   FROM pendaftaran_kelas pk 
                   JOIN users u ON pk.id_mahasiswa = u.id 
                   WHERE pk.id_kelas = $id_kelas";
$resultMahasiswa = mysqli_query($conn, $queryMahasiswa);

// Ambil materi
$queryMateri = "SELECT * FROM materi WHERE id_kelas = $id_kelas ORDER BY created_at DESC";
$resultMateri = mysqli_query($conn, $queryMateri);

// Ambil tugas
$queryTugas = "SELECT * FROM tugas WHERE id_kelas = $id_kelas ORDER BY created_at DESC";
$resultTugas = mysqli_query($conn, $queryTugas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas — <?php echo htmlspecialchars($kelas['nama_kelas']); ?></title>
    <link rel="stylesheet" href="../Css/admin.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>
<body>
<div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a class="brand" href="dashboard.php">
            <div class="logo" aria-hidden="true">UCA</div>
            <div class="brand-text">
                <h1>Universitas Cendekia Abditama</h1>
                <small>E-UCA Admin</small>
            </div>
        </a>
        <nav class="nav">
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
        <header class="topbar">
            <div class="left">
                <button class="icon-btn" id="toggleSidebar">☰</button>
            </div>
            <div class="right">
                <div class="user-chip">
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
            <h2>Detail Kelas: <?php echo htmlspecialchars($kelas['nama_kelas']); ?></h2>
            <p><strong>Kode Kelas:</strong> <?php echo htmlspecialchars($kelas['kode_kelas']); ?></p>
            <p><strong>Dosen:</strong> <?php echo htmlspecialchars($kelas['dosen']); ?></p>
            <p><strong>Semester:</strong> <?php echo htmlspecialchars($kelas['semester']); ?> | <strong>Tahun Ajaran:</strong> <?php echo htmlspecialchars($kelas['tahun_ajaran']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($kelas['status']); ?></p>
            <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($kelas['deskripsi']); ?></p>

            <!-- Mahasiswa -->
            <section class="card">
                <h3>Mahasiswa Terdaftar</h3>
                <?php if(mysqli_num_rows($resultMahasiswa) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($mhs=mysqli_fetch_assoc($resultMahasiswa)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($mhs['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($mhs['email']); ?></td>
                            <td>
                                <a href="hapus_mahasiswa.php?id_kelas=<?php echo $id_kelas; ?>&id_mahasiswa=<?php echo $mhs['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Hapus mahasiswa ini dari kelas?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>Tidak ada mahasiswa terdaftar.</p>
                <?php endif; ?>
            </section>

            <!-- Materi -->
            <section class="card">
                <h3>Materi</h3>
                <?php if(mysqli_num_rows($resultMateri) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($materi=mysqli_fetch_assoc($resultMateri)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($materi['judul']); ?></td>
                            <td><?php echo htmlspecialchars($materi['deskripsi']); ?></td>
                            <td>
                                <?php if($materi['file_materi']): ?>
                                <a href="../Uploads/<?php echo $materi['file_materi']; ?>" target="_blank">Download</a>
                                <?php else: ?>
                                Tidak ada file
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_materi.php?id=<?php echo $materi['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                                <a href="hapus_materi.php?id=<?php echo $materi['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Hapus materi ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>Belum ada materi.</p>
                <?php endif; ?>
            </section>

            <!-- Tugas -->
            <section class="card">
                <h3>Tugas</h3>
                <?php if(mysqli_num_rows($resultTugas) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Deadline</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($tugas=mysqli_fetch_assoc($resultTugas)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($tugas['judul']); ?></td>
                            <td><?php echo htmlspecialchars($tugas['deskripsi']); ?></td>
                            <td><?php echo $tugas['deadline']; ?></td>
                            <td>
                                <a href="edit_tugas.php?id=<?php echo $tugas['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                                <a href="hapus_tugas.php?id=<?php echo $tugas['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Hapus tugas ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>Belum ada tugas.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>
</div>

<script src="../JS/admin.js"></script>
</body>
</html>
