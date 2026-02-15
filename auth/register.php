<?php
// Include Header (untuk koneksi DB & Tailwind)
require_once '../components/header.php';

// Cek jika sudah login, lempar ke dashboard
if (isset($_SESSION['role'])) {
    $redirect = ($_SESSION['role'] == 'admin') ? '../admin/dashboard.php' : '../user/dashboard.php';
    header("Location: $redirect");
    exit;
}

// LOGIKA PHP: PROSES REGISTER
$error = '';
$success = '';

if (isset($_POST['register'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Validasi Sederhana
    if (empty($name) || empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Cek apakah username sudah ada
        $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $error = "Username/NIM sudah terdaftar!";
        } else {
            // Hashing Password (Keamanan)
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert ke Database
            $query = "INSERT INTO users (name, username, password, role) VALUES ('$name', '$username', '$password_hash', 'user')";
            if (mysqli_query($conn, $query)) {
                // Redirect ke Login dengan pesan sukses
                echo "<script>window.location='login.php?pesan=registered';</script>";
                exit;
            } else {
                $error = "Terjadi kesalahan sistem: " . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
        
        <div class="hidden md:block w-1/2 bg-umku relative">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-900 opacity-90"></div>
            <div class="relative z-10 flex flex-col justify-center items-center h-full text-white p-10 text-center">
                <i class="fa-solid fa-building-columns text-6xl mb-6"></i>
                <h2 class="text-3xl font-bold mb-2">SIM-RUANG</h2>
                <p class="text-indigo-100">Sistem Informasi Peminjaman Ruangan Universitas Muhammadiyah Kudus</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12">
            <div class="text-center md:text-left mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Buat Akun Baru</h1>
                <p class="text-sm text-gray-500">Silakan lengkapi data diri Anda</p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Gagal!</p>
                <p class="text-sm"><?= $error ?></p>
            </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap / Organisasi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="name" required placeholder="Contoh: BEM UMKU" 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username / NIM</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <input type="text" name="username" required placeholder="Masukkan NIM atau Username" 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" required placeholder="Buat password yang aman" 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <button type="submit" name="register" class="w-full bg-umku text-white font-bold py-3 rounded-lg hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="login.php" class="text-umku font-bold hover:underline">Login disini</a>
            </div>
            <div class="mt-2 text-center text-sm">
                <a href="../index.php" class="text-gray-400 hover:text-gray-600">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>