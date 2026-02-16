<?php
// 1. Panggil koneksi database
require_once 'config/database.php';

// 2. Tentukan Data Admin Baru
$name     = "Administrator UMKU";
$username = "admin";
$password = "admin123"; // Password murni yang akan kamu ketik saat login
$role     = "admin";

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>Setup Akun Admin</h2>";

// 3. Cek apakah username 'admin' sudah ada di database
$cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

if (mysqli_num_rows($cek_user) > 0) {
    echo "<p style='color: orange;'><b>Peringatan:</b> Username <strong>'$username'</strong> sudah ada di database. Kamu bisa langsung login.</p>";
} else {
    // 4. Hash Password (WAJIB agar bisa diverifikasi oleh password_verify di form login)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 5. Masukkan ke database
    $query = "INSERT INTO users (name, username, password, role) 
              VALUES ('$name', '$username', '$password_hash', '$role')";

    if (mysqli_query($conn, $query)) {
        echo "<p style='color: green;'><b>Berhasil!</b> Akun admin berhasil dibuat.</p>";
        echo "<ul>
                <li><b>Username:</b> $username</li>
                <li><b>Password:</b> $password</li>
              </ul>";
        echo "<a href='auth/login.php' style='padding: 10px 15px; background: #3730A3; color: white; text-decoration: none; border-radius: 5px;'>Pergi ke Halaman Login</a>";
    } else {
        echo "<p style='color: red;'><b>Gagal:</b> Terjadi kesalahan saat menyimpan data: " . mysqli_error($conn) . "</p>";
    }
}
echo "</div>";
