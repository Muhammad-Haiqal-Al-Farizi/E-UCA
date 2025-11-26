<?php
// Konfigurasi Database E-UCA
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'euca_db';

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset ke utf8mb4
$conn->set_charset("utf8mb4");

// Fungsi helper untuk debugging (opsional - hapus di production)
function debug_query($query) {
    global $conn;
    if ($conn->error) {
        echo "Error: " . $conn->error . "<br>";
        echo "Query: " . $query . "<br>";
    }
}

// Include file functions.php yang berisi helper functions
require_once __DIR__ . '/functions.php';
?>