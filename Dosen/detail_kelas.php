<?php
// Dosen/detail_kelas.php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('dosen');

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id_kelas = intval($_GET['id']);
$id_dosen = $_SESSION['user_id'];

// Ambil data kelas
$query = "SELECT * FROM kelas WHERE id = $id_kelas AND id_dosen = $id_dosen";
$kelas_result = mysqli_query($conn, $query);
if (mysqli_num_rows($kelas_result) == 0) {
    die('Kelas tidak ditemukan atau Anda tidak memiliki akses.');
}
$kelas = mysqli_fetch_assoc($kelas_result);

// ================== HANDLE UPLOAD MATERI ==================
$materi_success = $materi_error = '';
if (isset($_POST['upload_materi'])) {
    $judul = clean_input($_POST['judul_materi']);
    $deskripsi = clean_input($_POST['deskripsi_materi']);

    if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] == 0) {
        $file = $_FILES['file_materi'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['pdf','doc','docx','ppt','pptx','zip','rar'];

        if (!in_array(strtolower($ext), $allowed)) {
            $materi_error = 'Ekstensi file tidak diperbolehkan!';
        } else {
            $filename = uniqid() . '_' . $file['name'];
            $target = '../uploads/materi/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $size = $file['size'];
                $type = $file['type'];
                mysqli_query($conn, "INSERT INTO materi (id_kelas, judul, deskripsi, file_materi, tipe_file, ukuran_file)
                                     VALUES ($id_kelas, '$judul', '$deskripsi', '$filename', '$type', $size)");
                $materi_success = 'Materi berhasil diupload!';
            } else {
                $materi_error = 'Gagal mengupload file.';
            }
        }
    } else {
        $materi_error = 'Pilih file terlebih dahulu.';
    }
}

// ================== HANDLE BUAT TUGAS ==================
$tugas_success = $tugas_error = '';
if (isset($_POST['buat_tugas'])) {
    $judul = clean_input($_POST['judul_tugas']);
    $deskripsi = clean_input($_POST['deskripsi_tugas']);
    $deadline = $_POST['deadline_tugas'];
    $max_score = intval($_POST['max_score']);

    $file_tugas_name = null;
    if (isset($_FILES['file_tugas']) && $_FILES['file_tugas']['error'] == 0) {
        $file = $_FILES['file_tugas'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['pdf','doc','docx','ppt','pptx','zip','rar'];

        if (!in_array(strtolower($ext), $allowed)) {
            $tugas_error = 'Ekstensi file tugas tidak diperbolehkan!';
        } else {
            $file_tugas_name = uniqid() . '_' . $file['name'];
            $target = '../uploads/tugas/' . $file_tugas_name;
            if (!move_uploaded_file($file['tmp_name'], $target)) {
                $tugas_error = 'Gagal mengupload file tugas.';
            }
        }
    }

    if (!$tugas_error) {
        mysqli_query($conn, "INSERT INTO tugas (id_kelas, judul, deskripsi, file_tugas, deadline, max_score)
                             VALUES ($id_kelas, '$judul', '$deskripsi', " . ($file_tugas_name ? "'$file_tugas_name'" : "NULL") . ", '$deadline', $max_score)");
        $tugas_success = 'Tugas berhasil dibuat!';
    }
}

// ================== AMBIL DATA ==================
$materi_result = mysqli_query($conn, "SELECT * FROM materi WHERE id_kelas = $id_kelas ORDER BY created_at DESC");
$tugas_result = mysqli_query($conn, "SELECT * FROM tugas WHERE id_kelas = $id_kelas ORDER BY created_at DESC");
$pengumuman_result = mysqli_query($conn, "SELECT * FROM pengumuman WHERE id_kelas = $id_kelas ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - <?php echo $kelas['nama_kelas']; ?></title>
    <link rel="stylesheet" href="../Css/style.css">
    <link rel="stylesheet" href="../Css/dosen.css">
    <link rel="stylesheet" href="../Css/uca-theme.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>
<body>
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
    <h2>📚 Kelas: <?php echo $kelas['nama_kelas']; ?></h2>
    <p><strong>Kode Kelas:</strong> <?php echo $kelas['kode_kelas']; ?> | 
       <strong>Semester:</strong> <?php echo $kelas['semester']; ?> | 
       <strong>Tahun Ajaran:</strong> <?php echo $kelas['tahun_ajaran']; ?></p>

    <!-- ================== Form Upload Materi ================== -->
    <div class="card">
        <div class="card-header">📄 Upload Materi</div>
        <div class="card-body">
            <?php if ($materi_success): ?>
                <div class="alert alert-success"><?php echo $materi_success; ?></div>
            <?php endif; ?>
            <?php if ($materi_error): ?>
                <div class="alert alert-danger"><?php echo $materi_error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Materi</label>
                    <input type="text" name="judul_materi" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi_materi" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>File Materi</label>
                    <input type="file" name="file_materi" class="form-control" required>
                </div>
                <div class="footer-actions">
                    <button type="submit" name="upload_materi" class="btn btn-primary">✅ Upload Materi</button>
                    <a href="dashboard.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- ================== Form Buat Tugas ================== -->
    <div class="card" style="margin-top: 2rem;">
        <div class="card-header">📝 Buat Tugas Baru</div>
        <div class="card-body">
            <?php if ($tugas_success): ?>
                <div class="alert alert-success"><?php echo $tugas_success; ?></div>
            <?php endif; ?>
            <?php if ($tugas_error): ?>
                <div class="alert alert-danger"><?php echo $tugas_error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Tugas</label>
                    <input type="text" name="judul_tugas" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi Tugas</label>
                    <textarea name="deskripsi_tugas" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>File Tugas (opsional)</label>
                    <input type="file" name="file_tugas" class="form-control">
                </div>
                <div class="form-group">
                    <label>Deadline</label>
                    <input type="datetime-local" name="deadline_tugas" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Max Score</label>
                    <input type="number" name="max_score" class="form-control" value="100">
                </div>
                <div class="footer-actions">
                    <button type="submit" name="buat_tugas" class="btn btn-primary">✅ Buat Tugas</button>
                    <a href="dashboard.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- ================== Daftar Materi ================== -->
    <div class="card" style="margin-top: 2rem;">
        <div class="card-header">📄 Daftar Materi</div>
        <div class="card-body">
            <?php if (mysqli_num_rows($materi_result) > 0): ?>
                <ul>
                    <?php while($m = mysqli_fetch_assoc($materi_result)): ?>
                        <li>
                            <a href="../uploads/materi/<?php echo $m['file_materi']; ?>" target="_blank">
                                <?php echo $m['judul']; ?>
                            </a> 
                            (<?php echo date('d M Y H:i', strtotime($m['created_at'])); ?>)
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada materi.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- ================== Daftar Tugas ================== -->
    <div class="card" style="margin-top: 2rem;">
        <div class="card-header">📝 Daftar Tugas</div>
        <div class="card-body">
            <?php if (mysqli_num_rows($tugas_result) > 0): ?>
                <ul>
                    <?php while($t = mysqli_fetch_assoc($tugas_result)): ?>
                        <li>
                            <?php echo $t['judul']; ?> - Deadline: <?php echo date('d M Y H:i', strtotime($t['deadline'])); ?>
                            <?php if($t['file_tugas']): ?>
                                | <a href="../uploads/tugas/<?php echo $t['file_tugas']; ?>" target="_blank">Download</a>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada tugas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
