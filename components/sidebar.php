<?php
// Mendapatkan nama file script saat ini untuk class 'active'
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'user'; // Default user jika session kosong
?>

<aside class="w-64 bg-white border-r border-gray-200 h-screen fixed left-0 top-0 hidden md:block overflow-y-auto">
    <div class="h-16 flex items-center justify-center border-b border-gray-200">
        <a href="<?= $base_url ?>" class="flex items-center gap-2 font-bold text-xl text-umku">
            <i class="fa-solid fa-calendar-check"></i> SIM-RUANG
        </a>
    </div>

    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-umku text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'] ?? 'U', 0, 1) ?>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900"><?= $_SESSION['name'] ?? 'Tamu' ?></p>
                <p class="text-xs text-gray-500 capitalize"><?= $role ?></p>
            </div>
        </div>
    </div>

    <nav class="p-4 space-y-1">
        
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'dashboard.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
            <i class="fa-solid fa-gauge w-5"></i> Dashboard
        </a>

        <?php if ($role == 'admin'): ?>
            <p class="px-4 mt-6 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administrator</p>
            
            <a href="manage_rooms.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'manage_rooms.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
                <i class="fa-solid fa-building w-5"></i> Data Ruangan
            </a>
            
            <a href="manage_bookings.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'manage_bookings.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
                <i class="fa-solid fa-list-check w-5"></i> Persetujuan
                </a>
            
            <a href="users.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'users.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
                <i class="fa-solid fa-users w-5"></i> Pengguna
            </a>
        <?php endif; ?>

        <?php if ($role == 'user'): ?>
            <p class="px-4 mt-6 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu Peminjam</p>
            
            <a href="book_room.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'book_room.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
                <i class="fa-solid fa-plus-circle w-5"></i> Pinjam Ruangan
            </a>
            
            <a href="history.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors <?= $current_page == 'history.php' ? 'bg-umku text-white shadow-md' : 'text-gray-600 hover:bg-gray-50 hover:text-umku' ?>">
                <i class="fa-solid fa-clock-rotate-left w-5"></i> Riwayat Saya
            </a>
        <?php endif; ?>

        <div class="pt-4 mt-4 border-t border-gray-100">
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin keluar?')" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
            </a>
        </div>
    </nav>
</aside>