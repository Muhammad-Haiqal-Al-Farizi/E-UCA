<?php
// Dosen/tambah_materi.php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('dosen');

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}
$id_kelas = (int)$_GET['id'];
$id_dosen = $_SESSION['user_id'];

// Ambil data kelas
$result_kelas = mysqli_query($conn, "SELECT * FROM kelas WHERE id = $id_kelas AND id_dosen = $id_dosen");
if (mysqli_num_rows($result_kelas) == 0) {
    echo "<h2>Kelas tidak ditemukan!</h2>";
    exit;
}
$kelas = mysqli_fetch_assoc($result_kelas);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = clean_input($_POST['judul']);
    $konten = clean_input($_POST['konten']);

    $file_path = '';
    if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] == 0) {
        $uploads_dir = '../Uploads/materi';
        if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES['file_materi']['name']);
        $target_file = $uploads_dir . '/' . $file_name;

        if (move_uploaded_file($_FILES['file_materi']['tmp_name'], $target_file)) {
            $file_path = $file_name;
        } else {
            $error = 'Gagal mengunggah file.';
        }
    }

    if (!$error) {
        $query = "INSERT INTO materi (id_kelas, judul, konten, file, created_at) 
                  VALUES ($id_kelas, '$judul', '$konten', '$file_path', NOW())";
        if (mysqli_query($conn, $query)) {
            $success = "Materi berhasil ditambahkan!";
            header("refresh:2;url=detail_kelas.php?id=$id_kelas");
        } else {
            $error = "Gagal menambahkan materi: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Materi - <?php echo htmlspecialchars($kelas['nama_kelas']); ?></title>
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
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2>➕ Tambah Materi - <?php echo htmlspecialchars($kelas['nama_kelas']); ?></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>📄 Judul Materi <span style="color:red">*</span></label>
            <input type="text" name="judul" class="form-control" required placeholder="Contoh: Pengenalan PHP">
        </div>

        <div class="form-group">
            <label>📝 Konten Materi</label>
            <textarea name="konten" class="form-control" rows="6" placeholder="Tuliskan materi pembelajaran..."></textarea>
        </div>

        <div class="form-group">
            <label>📁 Upload File Materi</label>
            <input type="file" name="file_materi" class="form-control">
            <small style="color: #666;">Format: PDF, DOCX, PPTX, atau gambar (opsional)</small>
        </div>

        <!-- Footer button rapih -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex:1;">✅ Tambah Materi</button>
            <a href="detail_kelas.php?id=<?php echo $id_kelas; ?>" class="btn btn-secondary" style="flex:1; text-align:center;">⬅ Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
