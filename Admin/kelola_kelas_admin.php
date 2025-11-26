<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

// Ambil semua kelas
$query = "SELECT k.*, u.nama_lengkap AS nama_dosen FROM kelas k
          JOIN users u ON k.id_dosen = u.id
          ORDER BY k.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kelas - Admin</title>
<link rel="stylesheet" href="../Css/admin.css">
<link rel="stylesheet" href="../Css/components.css">
</head>
<body>
<a href="dashboard.php">← Kembali ke Dashboard</a>
<h2>Daftar Kelas</h2>
<table class="table">
<thead>
<tr>
<th>No</th><th>Nama Kelas</th><th>Dosen</th><th>Status</th><th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$no = 1;
while($kelas = mysqli_fetch_assoc($result)):
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $kelas['nama_kelas'] ?></td>
<td><?= $kelas['nama_dosen'] ?></td>
<td><?= ucfirst($kelas['status']) ?></td>
<td>
    <a href="detail_kelas_admin.php?id=<?= $kelas['id'] ?>" class="btn btn-info">Detail</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</body>
</html>
