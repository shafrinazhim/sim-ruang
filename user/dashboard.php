<?php
// 1. Include Components & Security
include '../components/header.php';

// Cek Level User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. LOGIKA PHP: Mengambil Data Statistik
// Hitung total booking saya
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id'");
$total_booking = mysqli_fetch_assoc($query_total)['total'];

// Hitung status pending
$query_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id' AND status = 'pending'");
$total_pending = mysqli_fetch_assoc($query_pending)['total'];

// Hitung status approved
$query_approved = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id' AND status = 'approved'");
$total_approved = mysqli_fetch_assoc($query_approved)['total'];

// 3. LOGIKA PHP: Mengambil Riwayat (Join dengan tabel Rooms)
$query_history = mysqli_query($conn, "SELECT b.*, r.name as room_name 
                                      FROM bookings b 
                                      JOIN rooms r ON b.room_id = r.id 
                                      WHERE b.user_id = '$user_id' 
                                      ORDER BY b.event_date DESC, b.start_time DESC");
?>

<div class="flex min-h-screen bg-gray-50">

    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">
        
        <div class="md:hidden flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
            </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Halo, <?= htmlspecialchars($_SESSION['name']) ?>! 👋</h1>
                <p class="text-gray-500 text-sm mt-1">Selamat datang di panel peminjaman ruangan.</p>
            </div>
            <a href="book_room.php" class="hidden md:inline-flex items-center px-4 py-2 bg-umku text-white rounded-lg hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                <i class="fa-solid fa-plus mr-2"></i> Ajukan Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Pengajuan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $total_booking ?></p>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-full">
                    <i class="fa-solid fa-folder-open text-xl"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Menunggu (Pending)</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $total_pending ?></p>
                </div>
                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-full">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Disetujui</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $total_approved ?></p>
                </div>
                <div class="p-3 bg-green-50 text-green-600 rounded-full">
                    <i class="fa-solid fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Riwayat Peminjaman Terakhir</h2>
                <a href="book_room.php" class="md:hidden text-sm text-umku font-bold">+ Ajukan</a>
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="p-4 font-semibold">Tanggal</th>
                            <th class="p-4 font-semibold">Kegiatan</th>
                            <th class="p-4 font-semibold">Ruangan</th>
                            <th class="p-4 font-semibold">Waktu</th>
                            <th class="p-4 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (mysqli_num_rows($query_history) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($query_history)): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 text-sm font-medium text-gray-900">
                                    <?= date('d M Y', strtotime($row['event_date'])) ?>
                                </td>
                                <td class="p-4 text-sm text-gray-600">
                                    <?= htmlspecialchars($row['event_name']) ?>
                                </td>
                                <td class="p-4 text-sm text-gray-600">
                                    <?= htmlspecialchars($row['room_name']) ?>
                                </td>
                                <td class="p-4 text-sm text-gray-500 font-mono">
                                    <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?>
                                </td>
                                <td class="p-4 text-center">
                                    <?php
                                        $statusClass = match($row['status']) {
                                            'approved' => 'bg-green-100 text-green-700 border-green-200',
                                            'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                            default => 'bg-yellow-100 text-yellow-700 border-yellow-200'
                                        };
                                        $statusLabel = match($row['status']) {
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu'
                                        };
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $statusClass ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">Belum ada riwayat peminjaman.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="md:hidden">
                <?php 
                // Reset pointer data karena sudah diloop diatas
                mysqli_data_seek($query_history, 0); 
                ?>
                <?php while ($row = mysqli_fetch_assoc($query_history)): ?>
                    <div class="p-4 border-b border-gray-100 last:border-0">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                <?= date('d M Y', strtotime($row['event_date'])) ?>
                            </span>
                            <?php
                                $statusClass = match($row['status']) {
                                    'approved' => 'text-green-600',
                                    'rejected' => 'text-red-600',
                                    default => 'text-yellow-600'
                                };
                            ?>
                            <span class="text-xs font-bold <?= $statusClass ?> capitalize">
                                <?= $row['status'] == 'approved' ? 'Disetujui' : ($row['status'] == 'rejected' ? 'Ditolak' : 'Menunggu') ?>
                            </span>
                        </div>
                        <h3 class="font-bold text-gray-800"><?= htmlspecialchars($row['event_name']) ?></h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fa-solid fa-location-dot text-umku w-4"></i> <?= htmlspecialchars($row['room_name']) ?>
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fa-regular fa-clock text-umku w-4"></i> 
                            <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?> WIB
                        </p>
                    </div>
                <?php endwhile; ?>
            </div>

        </div>
    </main>
</div>
</body>
</html>