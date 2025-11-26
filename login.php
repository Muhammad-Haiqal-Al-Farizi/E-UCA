<?php
session_start();
require_once 'config/database.php';

// Redirect jika sudah login
if(isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    if($role == 'admin') {
        header("Location: Admin/dashboard.php");
    } elseif($role == 'dosen') {
        header("Location: Dosen/dashboard.php");
    } else {
        header("Location: Mahasiswa/dashboard.php");
    }
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if(empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $hashed_password = md5($password);
        
        $stmt = $conn->prepare("SELECT id, username, nama_lengkap, email, role, status FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $hashed_password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if($user['status'] == 'nonaktif') {
                $error = "Akun Anda telah dinonaktifkan. Hubungi administrator!";
            } else {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                if($user['role'] == 'admin') {
                    header("Location: Admin/dashboard.php");
                } elseif($user['role'] == 'dosen') {
                    header("Location: Dosen/dashboard.php");
                } else {
                    header("Location: Mahasiswa/dashboard.php");
                }
                exit();
            }
        } else {
            $error = "Username atau password salah!";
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
    <title>Login - E-UCA</title>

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
            padding: 20px;
        }

        .login-container {
            background: var(--white);
            padding: 3rem 2.5rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 420px;
            border: 1px solid #eef2ee;
        }

        /* LOGO */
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

        .demo-accounts {
            background: var(--green-soft);
            border-left: 4px solid var(--green);
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .demo-accounts h4 {
            color: var(--green);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            font-weight: 700;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            color: #233;
            font-weight: 600;
        }

        .form-group { margin-bottom: 1.3rem; }

        input {
            width: 100%;
            padding: 0.9rem;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.25s ease;
        }

        input:focus {
            border-color: var(--green);
            box-shadow: 0 6px 18px rgba(34,138,77,0.1);
            outline: none;
        }

        /* BUTTON LOGIN */
        .btn-login {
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
        }

        .btn-login:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            background: #ffeaea;
            color: #b22;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border: 1px solid #ffcccc;
            text-align: center;
            font-weight: 600;
        }

        .register-link {
            text-align: center;
            margin-top: 1.2rem;
            color: var(--muted);
        }

        .register-link a {
            color: var(--green);
            text-decoration: none;
            font-weight: 700;
        }

        .register-link a:hover { text-decoration: underline; }

        .back-home {
            text-align: center;
            margin-top: 1rem;
        }

        .back-home a {
            color: var(--muted);
            text-decoration: none;
        }

        .back-home a:hover { color: var(--green); }

    </style>
</head>

<body>
    <div class="login-container">

        <!-- Logo UCA -->
        <div class="logo">
            <img src="img/logo_uca.jpg" alt="Logo UCA">
        </div>

        <h2>Login E-UCA</h2>
        <p class="subtitle">Masuk ke akun Anda</p>

        <div class="demo-accounts">
            <h4>🔑 Akun Demo:</h4>
            <p><strong>Admin:</strong> admin / admin123</p>
            <p><strong>Dosen:</strong> dosen1 / dosen123</p>
            <p><strong>Mahasiswa:</strong> mahasiswa1 / mhs123</p>
        </div>

        <?php if($error): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username"
                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>

        <div class="back-home">
            <a href="index.php">← Kembali ke Beranda</a>
        </div>

    </div>
</body>
</html>
