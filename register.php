<?php
session_start();
require_once 'config/database.php';

// Redirect jika sudah login
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    if(empty($username) || empty($nama_lengkap) || empty($email) || empty($password) || empty($role)) {
        $error = "Semua field harus diisi!";
    } elseif($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif(strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = "Username hanya boleh mengandung huruf, angka, dan underscore!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                $hashed_password = md5($password);
                
                $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, role, status, created_at) VALUES (?, ?, ?, ?, ?, 'aktif', NOW())");
                $stmt->bind_param("sssss", $username, $hashed_password, $nama_lengkap, $email, $role);
                
                if($stmt->execute()) {
                    $success = "Registrasi berhasil! Silakan login.";
                    header("refresh:2;url=login.php");
                } else {
                    $error = "Terjadi kesalahan. Silakan coba lagi.";
                }
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - E-UCA</title>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --green: #1e8a4d;
            --accent: #2b9b5b;
            --green-soft: #dff6e9;
            --white: #ffffff;
            --muted: #7d8693;
            --shadow: 0 6px 18px rgba(22,33,20,0.06);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto;
        }

        body {
            background: linear-gradient(180deg, #FFF9F0, #ffffff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-container {
            background: var(--white);
            padding: 3rem 2.5rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 460px;
            border: 1px solid #eef2ee;
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 1rem;
        }

        .logo img {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
        }

        h2 {
            text-align: center;
            color: var(--green);
            margin-bottom: 0.5rem;
            font-size: 1.9rem;
            font-weight: 800;
        }

        .subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 2rem;
        }

        .form-group { margin-bottom: 1.3rem; }

        label {
            display: block;
            margin-bottom: 0.4rem;
            color: #233;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 0.9rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.25s ease;
        }

        input:focus, select:focus {
            border-color: var(--green);
            box-shadow: 0 6px 18px rgba(34,138,77,0.1);
            outline: none;
        }

        .btn-register {
            width: 100%;
            padding: 1rem;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.25s ease;
            margin-top: 0.5rem;
        }

        .btn-register:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 600;
        }

        .alert-error {
            background: #ffeaea;
            color: #b22;
            border: 1px solid #ffcccc;
        }

        .alert-success {
            background: #eaffea;
            color: #1e8a4d;
            border: 1px solid #c5f1ce;
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--muted);
        }

        .login-link a {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover { text-decoration: underline; }

    </style>
</head>

<body>
    <div class="register-container">

        <!-- Logo Universitas -->
        <div class="logo">
            <img src="img/logo_uca.jpg" alt="Logo UCA">
        </div>

        <h2>Daftar E-UCA</h2>
        <p class="subtitle">Buat akun baru untuk memulai</p>

        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username"
                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap"
                value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="nama@email.com"
                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Daftar Sebagai</label>
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="mahasiswa" <?php echo (isset($_POST['role']) && $_POST['role'] == 'mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                    <option value="dosen" <?php echo (isset($_POST['role']) && $_POST['role'] == 'dosen') ? 'selected' : ''; ?>>Dosen</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" required placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn-register">Daftar</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>

    </div>
</body>
</html>
