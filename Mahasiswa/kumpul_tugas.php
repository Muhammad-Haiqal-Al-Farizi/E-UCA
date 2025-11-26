<?php
// Mahasiswa/kumpul_tugas.php
require_once '../Config/database.php';
cek_login();
cek_role('mahasiswa');

$id_tugas = isset($_GET['id_tugas']) ? (int)$_GET['id_tugas'] : 0;
$id_mahasiswa = $_SESSION['user_id'];
$success = '';
$error = '';

// Ambil data tugas dan verifikasi akses
$query = "SELECT t.*, k.id as id_kelas, k.nama_kelas 
          FROM tugas t 
          JOIN kelas k ON t.id_kelas = k.id 
          JOIN pendaftaran_kelas pk ON k.id = pk.id_kelas 
          WHERE t.id = $id_tugas AND pk.id_mahasiswa = $id_mahasiswa";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$tugas = mysqli_fetch_assoc($result);

// Cek apakah sudah mengumpulkan
$check = mysqli_query($conn, "SELECT * FROM pengumpulan_tugas WHERE id_tugas = $id_tugas AND id_mahasiswa = $id_mahasiswa");
if (mysqli_num_rows($check) > 0) {
    header('Location: kelas.php?id=' . $tugas['id_kelas']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $keterangan = clean_input($_POST['keterangan']);
    
    // Upload file
    $upload_dir = '../uploads/pengumpulan/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file = $_FILES['file_pengumpulan'];
    $file_name = $id_mahasiswa . '_' . time() . '_' . basename($file['name']);
    $file_path = $upload_dir . $file_name;
    $file_size = $file['size'];
    
    // Validasi file (max 5MB)
    if ($file_size > 5 * 1024 * 1024) {
        $error = 'Ukuran file maksimal 5MB!';
    } else {
        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            // Cek apakah terlambat
            $now = time();
            $deadline = strtotime($tugas['deadline']);
            $status = ($now > $deadline) ? 'terlambat' : 'dikumpulkan';
            
            $query = "INSERT INTO pengumpulan_tugas (id_tugas, id_mahasiswa, file_pengumpulan, keterangan, status) 
                      VALUES ($id_tugas, $id_mahasiswa, '$file_name', '$keterangan', '$status')";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Tugas berhasil dikumpulkan!';
                header('refresh:2;url=kelas.php?id=' . $tugas['id_kelas']);
            } else {
                $error = 'Gagal menyimpan data pengumpulan!';
                unlink($file_path);
            }
        } else {
            $error = 'Gagal upload file!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpulkan Tugas - E-UCA</title>
    <link rel="stylesheet" href="../Css/mahasiswa.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">E-UCA Mahasiswa</a>
        <div class="navbar-menu">
            <a href="dashboard.php">Dashboard</a>
            <div class="user-info">
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../logout.php" class="btn btn-danger" style="padding: 0.5rem 1rem;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div class="card-header">Kumpulkan Tugas</div>
            <div class="card-body">
                <h3><?php echo $tugas['judul']; ?></h3>
                <p><strong>Kelas:</strong> <?php echo $tugas['nama_kelas']; ?></p>
                <p><strong>Deadline:</strong> <?php echo tanggal_indo($tugas['deadline']); ?></p>
                <p><?php echo $tugas['deskripsi']; ?></p>

                <?php if ($tugas['file_tugas']): ?>
                    <p>
                        <a href="../uploads/tugas/<?php echo $tugas['file_tugas']; ?>" 
                           target="_blank" class="btn btn-secondary">📄 Lihat Soal</a>
                    </p>
                <?php endif; ?>

                <hr style="margin: 2rem 0;">

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">File Tugas * (Max 5MB)</label>
                        <input type="file" name="file_pengumpulan" class="form-control" required>
                        <small style="color: #666;">Format: PDF, DOC, DOCX, ZIP, RAR, JPG, PNG</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" 
                                  placeholder="Tambahkan catatan atau keterangan"></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-primary">Kumpulkan Tugas</button>
                        <a href="kelas.php?id=<?php echo $tugas['id_kelas']; ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../JS/mahasiswa.js"></script>
</body>
</html>