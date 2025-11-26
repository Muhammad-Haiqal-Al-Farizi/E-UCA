<?php
// Dosen/daftar_mahasiswa.php
require_once '../Config/database.php';
cek_login();
cek_role('dosen');

$id_kelas = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;

// Verifikasi kelas
$query_kelas = "SELECT * FROM kelas WHERE id = $id_kelas AND id_dosen = {$_SESSION['user_id']}";
$result_kelas = mysqli_query($conn, $query_kelas);

if (mysqli_num_rows($result_kelas) == 0) {
    header('Location: dashboard.php');
    exit();
}

$kelas = mysqli_fetch_assoc($result_kelas);

// Ambil daftar mahasiswa
$query = "SELECT u.*, pk.tanggal_join 
          FROM pendaftaran_kelas pk 
          JOIN users u ON pk.id_mahasiswa = u.id 
          WHERE pk.id_kelas = $id_kelas 
          ORDER BY u.nama_lengkap";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - E-UCA</title>
    <link rel="stylesheet" href="../Css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">E-UCA Dosen</a>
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
            <div class="card-header">
                Daftar Mahasiswa - <?php echo $kelas['nama_kelas']; ?>
                <a href="detail_kelas.php?id=<?php echo $id_kelas; ?>" class="btn btn-secondary" style="float: right; padding: 0.5rem 1rem;">Kembali</a>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Tanggal Bergabung</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($mhs = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $mhs['nama_lengkap']; ?></td>
                                <td><?php echo $mhs['username']; ?></td>
                                <td><?php echo $mhs['email']; ?></td>
                                <td><?php echo tanggal_indo($mhs['tanggal_join']); ?></td>
                                <td>
                                    <span class="badge <?php echo $mhs['status'] == 'aktif' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo ucfirst($mhs['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #666; padding: 2rem;">Belum ada mahasiswa yang bergabung</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../JS/script.js"></script>
</body>
</html>