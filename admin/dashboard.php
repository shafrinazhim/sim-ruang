<?php
// 1. Include Components
include '../components/header.php';

// 2. Cek Security (Hanya Admin)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

// 3. LOGIKA PHP: MENGAMBIL STATISTIK
// A. Jumlah Booking Pending (Butuh Persetujuan)
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$total_pending = mysqli_fetch_assoc($q_pending)['total'];

// B. Jumlah Kegiatan HARI INI (Approved)
$today = date('Y-m-d');
$q_today = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE event_date = '$today' AND status = 'approved'");
$total_today = mysqli_fetch_assoc($q_today)['total'];

// C. Jumlah User Terdaftar (Kecuali Admin)
$q_users = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$total_users = mysqli_fetch_assoc($q_users)['total'];

// D. Total Ruangan
$q_rooms = mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms");
$total_rooms = mysqli_fetch_assoc($q_rooms)['total'];

// 4. LOGIKA: AMBIL 5 BOOKING TERBARU
$query_recent = mysqli_query($conn, "SELECT b.*, r.name as room_name, u.name as user_name 
                                     FROM bookings b 
                                     JOIN rooms r ON b.room_id = r.id 
                                     JOIN users u ON b.user_id = u.id 
                                     ORDER BY b.created_at DESC 
                                     LIMIT 5");
?>

<div class="flex min-h-screen bg-gray-50">

    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">

        <div class="md:hidden flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">Admin Panel</h1>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
                <p class="text-gray-500 text-sm mt-1">Selamat datang, Administrator! Berikut ringkasan sistem hari ini.</p>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-sm text-gray-400">Tanggal Hari Ini</p>
                <p class="font-bold text-gray-700 text-lg">
                    <i class="fa-regular fa-calendar mr-1"></i> <?= date('d M Y') ?>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <a href="manage_bookings.php?status=pending" class="group bg-white p-5 rounded-xl shadow-sm border-l-4 border-yellow-500 hover:shadow-md transition flex items-center justify-between cursor-pointer">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1"><?= $total_pending ?></p>
                    <p class="text-xs text-gray-400 mt-1 group-hover:text-yellow-600 transition">Lihat Detail →</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </a>

            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Kegiatan Hari Ini</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1"><?= $total_today ?></p>
                    <p class="text-xs text-gray-400 mt-1">Status: Approved</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>

            <a href="users.php" class="group bg-white p-5 rounded-xl shadow-sm border-l-4 border-green-500 hover:shadow-md transition flex items-center justify-between cursor-pointer">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Peminjam</p>
                    <p class="text-3xl font-bold text-green-600 mt-1"><?= $total_users ?></p>
                    <p class="text-xs text-gray-400 mt-1 group-hover:text-green-600 transition">Kelola User →</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </a>

            <a href="manage_rooms.php" class="group bg-white p-5 rounded-xl shadow-sm border-l-4 border-indigo-500 hover:shadow-md transition flex items-center justify-between cursor-pointer">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Ruangan</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-1"><?= $total_rooms ?></p>
                    <p class="text-xs text-gray-400 mt-1 group-hover:text-indigo-600 transition">Kelola Ruangan →</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-building"></i>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Pengajuan Terbaru</h2>
                <a href="manage_bookings.php" class="text-sm font-bold text-umku hover:text-indigo-800 transition">
                    Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

            <?php if (mysqli_num_rows($query_recent) > 0): ?>

                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-4 font-semibold">Peminjam</th>
                                <th class="p-4 font-semibold">Kegiatan</th>
                                <th class="p-4 font-semibold">Ruangan</th>
                                <th class="p-4 font-semibold">Tanggal</th>
                                <th class="p-4 font-semibold text-center">Status</th>
                                <th class="p-4 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php while ($row = mysqli_fetch_assoc($query_recent)): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                                <?= substr($row['user_name'], 0, 1) ?>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['user_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 text-sm text-gray-600"><?= htmlspecialchars($row['event_name']) ?></td>
                                    <td class="p-4 text-sm text-gray-600"><?= htmlspecialchars($row['room_name']) ?></td>
                                    <td class="p-4 text-sm text-gray-500">
                                        <?= date('d M Y', strtotime($row['event_date'])) ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <?php
                                        $statusClass = match ($row['status']) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-yellow-100 text-yellow-700 animate-pulse' // Efek kedip untuk pending
                                        };
                                        $labelIndo = match ($row['status']) {
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu'
                                        };
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusClass ?>">
                                            <?= $labelIndo ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="manage_bookings.php?id=<?= $row['id'] ?>" class="text-gray-400 hover:text-umku transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden">
                    <?php
                    mysqli_data_seek($query_recent, 0);
                    ?>
                    <?php while ($row = mysqli_fetch_assoc($query_recent)): ?>
                        <div class="p-4 border-b border-gray-100 last:border-0 hover:bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold text-gray-600">
                                        <?= substr($row['user_name'], 0, 1) ?>
                                    </div>
                                    <span class="text-sm font-bold text-gray-900"><?= htmlspecialchars($row['user_name']) ?></span>
                                </div>
                                <?php
                                $statusClass = match ($row['status']) {
                                    'approved' => 'text-green-600 bg-green-50 border-green-200',
                                    'rejected' => 'text-red-600 bg-red-50 border-red-200',
                                    default => 'text-yellow-600 bg-yellow-50 border-yellow-200'
                                };
                                ?>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded border <?= $statusClass ?> uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </div>
                            <p class="text-sm font-medium text-gray-800 ml-8"><?= htmlspecialchars($row['event_name']) ?></p>
                            <div class="ml-8 mt-1 text-xs text-gray-500 flex gap-3">
                                <span><i class="fa-solid fa-building text-gray-400 mr-1"></i> <?= $row['room_name'] ?></span>
                                <span><i class="fa-regular fa-calendar text-gray-400 mr-1"></i> <?= date('d M', strtotime($row['event_date'])) ?></span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="p-12 text-center">
                    <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <i class="fa-solid fa-inbox text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada pengajuan</h3>
                    <p class="text-gray-500 text-sm">Data peminjaman terbaru akan muncul disini.</p>
                </div>
            <?php endif; ?>

        </div>

    </main>
</div>
</body>

</html>