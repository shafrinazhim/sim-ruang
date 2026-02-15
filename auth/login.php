<?php
require_once '../components/header.php';

// Cek jika sudah login
if (isset($_SESSION['role'])) {
    $redirect = ($_SESSION['role'] == 'admin') ? '../admin/dashboard.php' : '../user/dashboard.php';
    header("Location: $redirect");
    exit;
}

// LOGIKA PHP: PROSES LOGIN
$error = '';
$pesan_sukses = '';

// Menangkap pesan dari redirect (misal: setelah register)
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'registered') {
        $pesan_sukses = "Registrasi berhasil! Silakan login.";
    } elseif ($_GET['pesan'] == 'logout') {
        $pesan_sukses = "Anda telah berhasil logout.";
    } elseif ($_GET['pesan'] == 'belum_login') {
        $error = "Silakan login untuk mengakses halaman tersebut.";
    }
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        // Verifikasi Password Hash
        if (password_verify($password, $data['password'])) {
            // SET SESSION
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['name'] = $data['name'];
            $_SESSION['role'] = $data['role'];

            // Redirect sesuai Role
            if ($data['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden p-8 md:p-10 border border-gray-100">
        
        <div class="text-center mb-8">
            <div class="inline-block p-3 rounded-full bg-indigo-50 text-umku mb-4">
                <i class="fa-solid fa-right-to-bracket text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Selamat Datang</h1>
            <p class="text-sm text-gray-500">Masuk untuk mengelola peminjaman ruangan</p>
        </div>

        <?php if ($pesan_sukses): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm text-sm flex items-center">
            <i class="fa-solid fa-check-circle mr-2"></i>
            <?= $pesan_sukses ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm text-sm flex items-center">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
            <?= $error ?>
        </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username / NIM</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="username" required placeholder="Masukkan username" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required placeholder="Masukkan password" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                </div>
            </div>

            <button type="submit" name="login" class="w-full bg-umku text-white font-bold py-3 rounded-lg hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? 
            <a href="register.php" class="text-umku font-bold hover:underline">Daftar disini</a>
        </div>
        <div class="mt-2 text-center text-sm">
            <a href="../index.php" class="text-gray-400 hover:text-gray-600">← Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>