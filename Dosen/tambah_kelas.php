<?php
// Dosen/tambah_kelas.php
session_start();
require_once '../Config/database.php';
cek_login();
cek_role('dosen');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_kelas = strtoupper(clean_input($_POST['kode_kelas']));
    $nama_kelas = clean_input($_POST['nama_kelas']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $semester = clean_input($_POST['semester']);
    $tahun_ajaran = clean_input($_POST['tahun_ajaran']);
    $id_dosen = $_SESSION['user_id'];
    
    // Cek apakah kode kelas sudah ada
    $check = mysqli_query($conn, "SELECT * FROM kelas WHERE kode_kelas = '$kode_kelas'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = 'Kode kelas sudah digunakan!';
    } else {
        $query = "INSERT INTO kelas (kode_kelas, nama_kelas, deskripsi, id_dosen, semester, tahun_ajaran) 
                  VALUES ('$kode_kelas', '$nama_kelas', '$deskripsi', $id_dosen, '$semester', '$tahun_ajaran')";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Kelas berhasil dibuat!';
            header('refresh:2;url=dashboard.php');
        } else {
            $error = 'Gagal membuat kelas: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - E-UCA</title>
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
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <span class="breadcrumb-item">
                <a href="dashboard.php">🏠 Dashboard</a>
            </span>
            <span class="breadcrumb-separator">›</span>
            <span class="breadcrumb-item">Buat Kelas Baru</span>
        </div>

        <h2>➕ Buat Kelas Baru</h2>

        <!-- Info Panel -->
        <div style="background: linear-gradient(135deg, rgba(30, 77, 139, 0.1) 0%, rgba(45, 139, 62, 0.1) 100%); 
                    padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid var(--uca-primary);">
            <div style="display: flex; gap: 1rem; align-items: start;">
                <div style="font-size: 2rem;">💡</div>
                <div>
                    <h4 style="margin: 0 0 0.5rem 0; color: var(--uca-primary);">Tips Membuat Kelas</h4>
                    <ul style="margin: 0; padding-left: 1.5rem; color: #666;">
                        <li>Gunakan kode kelas yang unik dan mudah diingat</li>
                        <li>Berikan nama kelas yang jelas dan deskriptif</li>
                        <li>Bagikan kode kelas kepada mahasiswa setelah kelas dibuat</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                📝 Formulir Kelas Baru
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <strong>✅ Berhasil!</strong> <?php echo $success; ?>
                        <br>Anda akan diarahkan ke dashboard...
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <strong>❌ Error!</strong> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="formKelas" onsubmit="return validateForm()">
                    <!-- Kode Kelas -->
                    <div class="form-group">
                        <label class="form-label">
                            🔑 Kode Kelas <span style="color: red;">*</span>
                        </label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" 
                                   id="kode_kelas"
                                   name="kode_kelas" 
                                   class="form-control" 
                                   required 
                                   placeholder="Contoh: IF101, MTK201, FIS301"
                                   maxlength="20"
                                   style="flex: 1;">
                            <button type="button" 
                                    class="btn btn-secondary" 
                                    onclick="generateKodeKelas()"
                                    title="Generate kode otomatis">
                                🎲 Generate
                            </button>
                        </div>
                        <small style="color: #666; display: block; margin-top: 0.5rem;">
                            💡 Kode harus unik. Klik "Generate" untuk membuat kode otomatis.
                        </small>
                    </div>

                    <!-- Nama Kelas -->
                    <div class="form-group">
                        <label class="form-label">
                            📚 Nama Kelas <span style="color: red;">*</span>
                        </label>
                        <input type="text" 
                               name="nama_kelas" 
                               class="form-control" 
                               required 
                               placeholder="Contoh: Pemrograman Web, Matematika Diskrit"
                               id="nama_kelas">
                        <small style="color: #666; display: block; margin-top: 0.5rem;">
                            💡 Berikan nama yang jelas dan mudah dipahami mahasiswa.
                        </small>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label class="form-label">
                            📄 Deskripsi Kelas
                        </label>
                        <textarea name="deskripsi" 
                                  class="form-control" 
                                  rows="4"
                                  placeholder="Tuliskan deskripsi singkat tentang kelas ini, materi yang akan dipelajari, dan tujuan pembelajaran..."></textarea>
                        <small style="color: #666; display: block; margin-top: 0.5rem;">
                            💡 Deskripsi membantu mahasiswa memahami konten kelas.
                        </small>
                    </div>

                    <!-- Row: Semester & Tahun Ajaran -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                        <!-- Semester -->
                        <div class="form-group">
                            <label class="form-label">
                                📅 Semester <span style="color: red;">*</span>
                            </label>
                            <select name="semester" class="form-control" required id="semester">
                                <option value="">-- Pilih Semester --</option>
                                <option value="Ganjil">Ganjil (1, 3, 5, 7)</option>
                                <option value="Genap">Genap (2, 4, 6, 8)</option>
                            </select>
                        </div>

                        <!-- Tahun Ajaran -->
                        <div class="form-group">
                            <label class="form-label">
                                🗓️ Tahun Ajaran <span style="color: red;">*</span>
                            </label>
                            <input type="text" 
                                   name="tahun_ajaran" 
                                   class="form-control" 
                                   required 
                                   placeholder="Contoh: 2024/2025"
                                   maxlength="20"
                                   id="tahun_ajaran"
                                   value="<?php echo date('Y') . '/' . (date('Y') + 1); ?>">
                            <small style="color: #666; display: block; margin-top: 0.5rem;">
                                💡 Format: YYYY/YYYY
                            </small>
                        </div>
                    </div>

                    <!-- Preview Kelas -->
                    <div id="previewKelas" style="display: none; background: var(--uca-light); padding: 1.5rem; border-radius: 8px; margin-top: 1.5rem; border: 2px dashed var(--uca-primary);">
                        <h4 style="margin: 0 0 1rem 0; color: var(--uca-primary);">👁️ Preview Kelas</h4>
                        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: var(--shadow-sm);">
                            <div style="display: flex; align-items: start; gap: 1rem;">
                                <div style="width: 60px; height: 60px; background: var(--uca-gradient-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    📚
                                </div>
                                <div style="flex: 1;">
                                    <h3 id="previewNama" style="margin: 0 0 0.5rem 0; color: var(--uca-dark);">-</h3>
                                    <p style="margin: 0 0 0.5rem 0; color: #666;">
                                        <strong>Kode:</strong> <span id="previewKode">-</span>
                                    </p>
                                    <p style="margin: 0; color: #666;" id="previewSemester">-</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e0e0e0;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            ✅ Buat Kelas
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary" style="flex: 1; text-align: center;">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips Additional -->
        <div style="margin-top: 2rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-sm); border-left: 4px solid var(--uca-secondary);">
                    <h4 style="margin: 0 0 0.5rem 0; color: var(--uca-secondary);">🎯 Setelah Membuat Kelas</h4>
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        Bagikan kode kelas kepada mahasiswa melalui email atau platform komunikasi. Mahasiswa dapat bergabung menggunakan kode tersebut.
                    </p>
                </div>
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-sm); border-left: 4px solid var(--uca-accent);">
                    <h4 style="margin: 0 0 0.5rem 0; color: var(--uca-accent);">📤 Upload Konten</h4>
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        Setelah kelas dibuat, Anda dapat langsung mengupload materi pembelajaran dan membuat tugas untuk mahasiswa.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="../JS/script.js"></script>
    <script src="../JS/dosen.js"></script>
    <script>
        // Generate random kode kelas
        function generateKodeKelas() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let kode = '';
            for (let i = 0; i < 6; i++) {
                kode += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('kode_kelas').value = kode;
            updatePreview();
        }

        // Update preview real-time
        function updatePreview() {
            const kode = document.getElementById('kode_kelas').value;
            const nama = document.getElementById('nama_kelas').value;
            const semester = document.getElementById('semester').value;
            const tahun = document.getElementById('tahun_ajaran').value;
            
            const preview = document.getElementById('previewKelas');
            
            if (kode && nama) {
                preview.style.display = 'block';
                document.getElementById('previewKode').textContent = kode || '-';
                document.getElementById('previewNama').textContent = nama || '-';
                document.getElementById('previewSemester').textContent = 
                    (semester && tahun) ? `📅 Semester ${semester} - ${tahun}` : '-';
            } else {
                preview.style.display = 'none';
            }
        }

        // Attach event listeners
        document.getElementById('kode_kelas').addEventListener('input', updatePreview);
        document.getElementById('nama_kelas').addEventListener('input', updatePreview);
        document.getElementById('semester').addEventListener('change', updatePreview);
        document.getElementById('tahun_ajaran').addEventListener('input', updatePreview);

        // Validate form
        function validateForm() {
            const kode = document.getElementById('kode_kelas').value.trim();
            const nama = document.getElementById('nama_kelas').value.trim();
            const semester = document.getElementById('semester').value;
            const tahun = document.getElementById('tahun_ajaran').value.trim();

            if (kode.length < 3) {
                alert('❌ Kode kelas minimal 3 karakter!');
                return false;
            }

            if (nama.length < 3) {
                alert('❌ Nama kelas minimal 3 karakter!');
                return false;
            }

            if (!semester) {
                alert('❌ Pilih semester terlebih dahulu!');
                return false;
            }

            if (!tahun.match(/^\d{4}\/\d{4}$/)) {
                alert('❌ Format tahun ajaran harus YYYY/YYYY (contoh: 2024/2025)');
                return false;
            }

            // Show loading
            const btn = event.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"></span> Membuat kelas...';

            return true;
        }

        // Auto-format tahun ajaran
        document.getElementById('tahun_ajaran').addEventListener('blur', function() {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value.length >= 4) {
                const year1 = value.substring(0, 4);
                const year2 = value.length >= 8 ? value.substring(4, 8) : parseInt(year1) + 1;
                this.value = year1 + '/' + year2;
                updatePreview();
            }
        });

        // Convert kode to uppercase
        document.getElementById('kode_kelas').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>