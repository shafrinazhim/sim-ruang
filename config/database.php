<?php
date_default_timezone_set('Asia/Jakarta');

// 2. KONFIGURASI DATABASE
$host = "localhost";
$user = "root";    
$pass = "";         
$db   = "db_peminjaman"; 

// 3. MEMBUAT KONEKSI
$conn = mysqli_connect($host, $user, $pass, $db);

// 4. CEK KONEKSI
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// 5. BASE URL
$base_url = "http://localhost/sim-ruang/";

// Fungsi helper sederhana untuk redirect (opsional)
function redirect($url) {
    global $base_url;
    header("Location: " . $base_url . $url);
    exit;
}

// Fungsi untuk mencegah inputan nakal (SQL Injection basic prevention)
function bersihkan($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars($data));
}

?>