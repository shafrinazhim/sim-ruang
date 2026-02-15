<nav class="bg-white shadow-md fixed w-full z-50 top-0" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <div class="flex-shrink-0 flex items-center">
                <a href="<?= $base_url ?>index.php" class="flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-umku text-2xl"></i>
                    <span class="font-bold text-xl tracking-tight text-gray-900">SIM-RUANG <span class="text-umku">UMKU</span></span>
                </a>
            </div>

            <div class="hidden md:flex md:items-center md:space-x-8">
                <a href="<?= $base_url ?>index.php" class="text-gray-600 hover:text-umku px-3 py-2 rounded-md text-sm font-medium transition">Jadwal</a>
                <a href="<?= $base_url ?>about.php" class="text-gray-600 hover:text-umku px-3 py-2 rounded-md text-sm font-medium transition">Panduan</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php 
                        $dashboard_link = ($_SESSION['role'] == 'admin') ? 'admin/dashboard.php' : 'user/dashboard.php';
                    ?>
                    <a href="<?= $base_url . $dashboard_link ?>" class="bg-umku text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                        <i class="fa-solid fa-gauge mr-2"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= $base_url ?>auth/login.php" class="text-umku border border-umku hover:bg-umku hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Log in
                    </a>
                <?php endif; ?>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl" x-show="!mobileMenuOpen"></i>
                    <i class="fa-solid fa-xmark text-2xl" x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white border-t border-gray-100">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="<?= $base_url ?>index.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-umku hover:bg-gray-50">Jadwal</a>
            <a href="<?= $base_url ?>about.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-umku hover:bg-gray-50">Panduan</a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="<?= $base_url ?>auth/login.php" class="block px-3 py-2 rounded-md text-base font-medium text-umku font-bold hover:bg-gray-50">Login</a>
            <?php else: ?>
                <a href="<?= $base_url . $dashboard_link ?>" class="block px-3 py-2 rounded-md text-base font-medium text-umku font-bold hover:bg-gray-50">Ke Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="h-16"></div>