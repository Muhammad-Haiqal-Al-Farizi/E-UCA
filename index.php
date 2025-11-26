<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-UCA - Platform E-Learning</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
       * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --green: #1e8a4d;
    --accent: #2b9b5b;
    --green-soft: #dff6e9;
    --white: #ffffff;
    --muted: #7d8693;
    --radius: 12px;
    --shadow: 0 6px 18px rgba(22,33,20,0.06);
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto;
}

body {
    background: linear-gradient(180deg, #FFF9F0, #ffffff);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar {
    background: var(--white);
    padding: 1rem 5%;
    border-bottom: 1px solid #eef2ee;
    box-shadow: var(--shadow);
}

.nav-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: auto;
}


.brand-wrapper {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.logo img {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    object-fit: cover;
}

.brand-text h1 {
    font-size: 1.3rem;
    margin: 0;
    color: var(--green);
}

.brand-text small {
    color: var(--muted);
    font-size: 0.8rem;
}

/* BUTTONS */
.btn {
    padding: 0.6rem 1.3rem;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.25s ease;
    font-weight: 600;
    border: 1px solid transparent;
}

.btn-login {
    background: transparent;
    color: var(--green);
    border: 1px solid var(--green);
}

.btn-login:hover {
    background: var(--green-soft);
}

.btn-register {
    background: var(--green);
    color: white;
}

.btn-register:hover {
    background: var(--accent);
    transform: translateY(-2px);
}

/* HERO */
.hero {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 5%;
}

.hero-content {
    text-align: center;
    max-width: 800px;
}

.hero-content h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--green);
}

.hero-content p {
    font-size: 1.25rem;
    color: var(--muted);
    margin-bottom: 2rem;
}

/* FEATURE CARDS */
.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
    margin-top: 2.5rem;
}

.feature-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 2rem;
    box-shadow: var(--shadow);
    border: 1px solid #eef2ee;
    cursor: default;
    transition: transform 0.25s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--green);
}

.feature-card h3 {
    font-size: 1.3rem;
    color: var(--green);
    margin-bottom: 0.4rem;
}

.feature-card p {
    font-size: 0.95rem;
    color: var(--muted);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.2rem;
    }

    .hero-content p {
        font-size: 1.1rem;
    }

    .features {
        grid-template-columns: 1fr;
    }
}

    </style>
</head>
<body>
    <nav class="navbar">
    <div class="nav-content">

        <div class="brand-wrapper">
            <div class="logo">
                <img src="img/logo_uca.jpg" alt="Logo E-UCA">
            </div>
            <div class="brand-text">
                <h1>E-UCA</h1>
                <small>Universitas Cendekia Abditama</small>
            </div>
        </div>

        <div class="nav-buttons">
            <a href="login.php" class="btn btn-login">Masuk</a>
            <a href="register.php" class="btn btn-register">Daftar</a>
        </div>

    </div>
</nav>


    <section class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di E-UCA</h1>
            <p>Platform E-Learning Modern untuk Pembelajaran yang Lebih Efektif</p>
            
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h3>Untuk Dosen</h3>
                    <p>Kelola kelas, upload materi, dan buat tugas dengan mudah</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍🎓</div>
                    <h3>Untuk Mahasiswa</h3>
                    <p>Akses materi, kumpulkan tugas, dan pantau nilai Anda</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚙️</div>
                    <h3>Manajemen Mudah</h3>
                    <p>Sistem administrasi yang terintegrasi dan user-friendly</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>