<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

$success = '';
$error = '';

// Tambah user
if (isset($_POST['add_user'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role         = $_POST['role'];

    $query = "INSERT INTO users (nama_lengkap, username, password, role) 
              VALUES ('$nama_lengkap','$username','$password','$role')";

    if (mysqli_query($conn, $query)) {
        $success = "User berhasil ditambahkan.";
    } else {
        $error = "Gagal menambahkan user.";
    }
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: kelola_user.php");
    exit;
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Kelola User — E-UCA</title>

    <link rel="stylesheet" href="../Css/admin.css">
    <link rel="stylesheet" href="../Css/components.css">
</head>

<body>
<div class="app">

    <!-- SIDEBAR (SAMA DENGAN DASHBOARD) -->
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
            <a href="kelola_user.php" class="nav-item active"><span class="icon">👥</span><span class="text">Kelola User</span></a>
            <a href="tambah_kelas.php" class="nav-item"><span class="icon">📚</span><span class="text">Kelas</span></a>
            <a href="laporan.php" class="nav-item"><span class="icon">📊</span><span class="text">Laporan</span></a>
            <a href="settings.php" class="nav-item"><span class="icon">⚙️</span><span class="text">Pengaturan</span></a>
        </nav>

        <div class="sidebar-footer">
            <div class="divider"></div>
            <div class="muted small">Versi E-UCA • 1.0</div>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="main-wrap">

        <!-- TOPBAR (SAMA DENGAN DASHBOARD) -->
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

        <!-- MAIN CONTENT -->
        <main class="main">

            <!-- Notifikasi -->
            <?php if ($success): ?>
                <div class="card" style="padding:1rem;background:#e8fff0;color:#1e8a4d;">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="card" style="padding:1rem;background:#ffe8e8;color:#b00;">
                    <?= $error ?>
                </div>
            <?php endif; ?>


            <!-- FORM TAMBAH USER -->
            <section class="card">
                <div class="card-header">Tambah User</div>
                <div class="card-body">

                    <form method="POST">
                        <div class="form-grid">

                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="admin">Admin</option>
                                    <option value="dosen">Dosen</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                </select>
                            </div>

                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add_user" class="btn primary">Simpan</button>
                        </div>
                    </form>

                </div>
            </section>

            <!-- TABEL USER -->
            <section class="card">
                <div class="card-header">Daftar User</div>
                <div class="card-body">

                    <table width="100%" cellpadding="10">
                        <tr style="background:#f4f7f4;font-weight:700">
                            <td>ID</td>
                            <td>Nama Lengkap</td>
                            <td>Username</td>
                            <td>Role</td>
                            <td>Email</td>
                            <td>Aksi</td>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['role']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <a href="kelola_user.php?hapus=<?= $row['id'] ?>" 
                                   class="btn btn-ghost" 
                                   style="color:#b00;border-color:#b00"
                                   onclick="return confirm('Hapus user ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                    </table>

                </div>
            </section>

        </main>

    </div>
</div>

<script src="../JS/admin.js"></script>
</body>
</html>
