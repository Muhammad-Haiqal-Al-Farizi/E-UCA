<?php
/**
 * File Functions.php
 * Berisi fungsi-fungsi helper untuk E-UCA
 */

// Fungsi untuk cek apakah user sudah login
function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

// Fungsi untuk cek role user
function cek_role($allowed_roles) {
    if (!isset($_SESSION['role'])) {
        header("Location: ../login.php");
        exit();
    }
    
    // Jika $allowed_roles adalah string, ubah jadi array
    if (!is_array($allowed_roles)) {
        $allowed_roles = array($allowed_roles);
    }
    
    // Cek apakah role user ada dalam daftar role yang diizinkan
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        echo "<script>
                alert('Anda tidak memiliki akses ke halaman ini!');
                window.location.href='../login.php';
              </script>";
        exit();
    }
}

// Fungsi untuk membersihkan input dari user
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk format tanggal ke bahasa Indonesia
function tanggal_indo($tanggal, $cetak_hari = false) {
    if (empty($tanggal) || $tanggal == '0000-00-00' || $tanggal == '0000-00-00 00:00:00') {
        return '-';
    }
    
    $hari = array(
        1 => 'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    );
    
    $bulan = array(
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    
    $split = explode('-', $tanggal);
    
    // Cek jika format datetime (YYYY-MM-DD HH:MM:SS)
    if (strpos($split[2], ' ') !== false) {
        $split2 = explode(' ', $split[2]);
        $tgl = $split2[0];
        $waktu = $split2[1];
    } else {
        $tgl = $split[2];
        $waktu = '';
    }
    
    $result = $tgl . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
    
    if ($cetak_hari) {
        $num = date('N', strtotime($tanggal));
        $result = $hari[$num] . ', ' . $result;
    }
    
    if (!empty($waktu)) {
        $result .= ' ' . substr($waktu, 0, 5);
    }
    
    return $result;
}

// Fungsi untuk mengecek apakah file yang diupload adalah gambar
function is_image($filename) {
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed_extensions);
}

// Fungsi untuk mengecek apakah file yang diupload adalah dokumen
function is_document($filename) {
    $allowed_extensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar');
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed_extensions);
}

// Fungsi untuk format ukuran file
function format_size($bytes) {
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    return $bytes;
}

// Fungsi untuk generate kode unik
function generate_kode($prefix = '', $length = 8) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = $prefix;
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

// Fungsi untuk mengecek apakah deadline sudah lewat
function is_deadline_passed($deadline) {
    return strtotime($deadline) < time();
}

// Fungsi untuk menghitung sisa hari
function days_remaining($deadline) {
    $now = time();
    $deadline_time = strtotime($deadline);
    $diff = $deadline_time - $now;
    
    if ($diff < 0) {
        return 0;
    }
    
    return ceil($diff / (60 * 60 * 24));
}

// Fungsi untuk format waktu relatif (misal: 2 jam yang lalu)
function time_elapsed($datetime) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->y > 0) {
        return $diff->y . ' tahun yang lalu';
    } elseif ($diff->m > 0) {
        return $diff->m . ' bulan yang lalu';
    } elseif ($diff->d > 0) {
        return $diff->d . ' hari yang lalu';
    } elseif ($diff->h > 0) {
        return $diff->h . ' jam yang lalu';
    } elseif ($diff->i > 0) {
        return $diff->i . ' menit yang lalu';
    } else {
        return 'Baru saja';
    }
}

// Fungsi untuk validasi email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fungsi untuk sanitasi nama file
function sanitize_filename($filename) {
    // Hapus karakter spesial
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    // Hapus multiple underscore
    $filename = preg_replace('/_+/', '_', $filename);
    return $filename;
}

// Fungsi untuk upload file
function upload_file($file, $target_dir, $allowed_types = array(), $max_size = 5242880) {
    $result = array('success' => false, 'message' => '', 'filename' => '');
    
    // Cek apakah file di-upload
    if (!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE) {
        $result['message'] = 'Tidak ada file yang diupload';
        return $result;
    }
    
    // Cek error upload
    if ($file['error'] != UPLOAD_ERR_OK) {
        $result['message'] = 'Terjadi kesalahan saat upload file';
        return $result;
    }
    
    // Cek ukuran file
    if ($file['size'] > $max_size) {
        $result['message'] = 'Ukuran file terlalu besar (maksimal ' . format_size($max_size) . ')';
        return $result;
    }
    
    // Cek ekstensi file
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!empty($allowed_types) && !in_array($file_ext, $allowed_types)) {
        $result['message'] = 'Tipe file tidak diizinkan. Hanya: ' . implode(', ', $allowed_types);
        return $result;
    }
    
    // Generate nama file unik
    $filename = time() . '_' . sanitize_filename($file['name']);
    $target_file = $target_dir . '/' . $filename;
    
    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        $result['success'] = true;
        $result['message'] = 'File berhasil diupload';
        $result['filename'] = $filename;
    } else {
        $result['message'] = 'Gagal mengupload file';
    }
    
    return $result;
}

// Fungsi untuk delete file
function delete_file($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

// Fungsi untuk get user info by ID
function get_user_info($conn, $user_id) {
    $stmt = $conn->prepare("SELECT id, username, nama_lengkap, email, role, foto_profil, status FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Fungsi untuk pagination
function paginate($total_rows, $per_page, $current_page) {
    $total_pages = ceil($total_rows / $per_page);
    $offset = ($current_page - 1) * $per_page;
    
    return array(
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'per_page' => $per_page,
        'offset' => $offset,
        'total_rows' => $total_rows
    );
}

// Fungsi untuk escape output
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk redirect
function redirect($url, $message = '', $type = 'success') {
    if (!empty($message)) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit();
}

// Fungsi untuk menampilkan flash message
function show_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = isset($_SESSION['flash_type']) ? $_SESSION['flash_type'] : 'info';
        
        $alert_class = '';
        switch ($type) {
            case 'success':
                $alert_class = 'alert-success';
                break;
            case 'error':
                $alert_class = 'alert-danger';
                break;
            case 'warning':
                $alert_class = 'alert-warning';
                break;
            default:
                $alert_class = 'alert-info';
        }
        
        echo "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}
?>