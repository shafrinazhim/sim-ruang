<?php
include '../components/header.php';

// 1. Cek Security (Hanya User)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$msg_type = "";
$msg_text = "";

// 2. LOGIKA: PEMBATALAN (CANCEL)
if (isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];

    // Pastikan yang dihapus adalah milik user sendiri dan statusnya masih pending
    $cek = mysqli_query($conn, "SELECT * FROM bookings WHERE id = '$booking_id' AND user_id = '$user_id' AND status = 'pending'");

    if (mysqli_num_rows($cek) > 0) {
        // Kita ubah statusnya jadi 'cancelled' (bukan dihapus permanen, agar ada record)
        // Atau bisa DELETE jika ingin hapus permanen. Disini saya pakai DELETE agar bersih.
        $delete = mysqli_query($conn, "DELETE FROM bookings WHERE id = '$booking_id'");

        if ($delete) {
            $msg_type = "success";
            $msg_text = "Pengajuan berhasil dibatalkan/dihapus.";
        } else {
            $msg_type = "error";
            $msg_text = "Gagal membatalkan: " . mysqli_error($conn);
        }
    } else {
        $msg_type = "error";
        $msg_text = "Data tidak ditemukan atau status sudah diproses admin.";
    }
}

// 3. LOGIKA: FILTER DATA (Tabs)
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$where_clause = "WHERE b.user_id = '$user_id'";

if ($filter_status != 'all') {
    $where_clause .= " AND b.status = '$filter_status'";
}

// Query Utama
$query = "SELECT b.*, r.name as room_name 
          FROM bookings b 
          JOIN rooms r ON b.room_id = r.id 
          $where_clause
          ORDER BY b.event_date DESC, b.start_time DESC";

$result = mysqli_query($conn, $query);
?>

<div class="flex min-h-screen bg-gray-50">

    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">

        <?php if ($msg_text): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-5 right-5 z-50 px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 text-white 
                 <?= $msg_type == 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fa-solid <?= $msg_type == 'success' ? 'fa-check-circle' : 'fa-circle-xmark' ?> text-xl"></i>
                <div>
                    <h4 class="font-bold"><?= $msg_type == 'success' ? 'Berhasil' : 'Gagal' ?></h4>
                    <p class="text-sm"><?= $msg_text ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman</h1>
                <p class="text-gray-500 text-sm">Pantau status pengajuan ruangan Anda disini.</p>
            </div>
            <a href="book_room.php" class="hidden md:inline-flex items-center px-4 py-2 bg-umku text-white rounded-lg hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30 text-sm font-medium">
                <i class="fa-solid fa-plus mr-2"></i> Ajukan Baru
            </a>
        </div>

        <div class="flex space-x-2 mb-6 overflow-x-auto pb-2 no-scrollbar border-b border-gray-200">
            <?php
            $tabs = [
                'all' => 'Semua',
                'pending' => 'Menunggu',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak'
            ];
            foreach ($tabs as $key => $label):
                $active = ($filter_status == $key) ? 'border-umku text-umku bg-indigo-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300';
            ?>
                <a href="?status=<?= $key ?>" class="whitespace-nowrap py-2 px-4 border-b-2 font-medium text-sm transition-colors rounded-t-lg <?= $active ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden min-h-[400px]">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-4 font-semibold w-10">No</th>
                                <th class="p-4 font-semibold">Tanggal & Waktu</th>
                                <th class="p-4 font-semibold">Nama Kegiatan</th>
                                <th class="p-4 font-semibold">Ruangan</th>
                                <th class="p-4 font-semibold text-center">Status</th>
                                <th class="p-4 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition group">
                                    <td class="p-4 text-gray-400 text-sm"><?= $no++ ?></td>
                                    <td class="p-4">
                                        <div class="text-sm font-bold text-gray-900"><?= date('d M Y', strtotime($row['event_date'])) ?></div>
                                        <div class="text-xs text-gray-500 font-mono mt-1">
                                            <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="text-sm font-medium text-gray-800"><?= htmlspecialchars($row['event_name']) ?></div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            <i class="fa-solid fa-users text-gray-400 mr-1"></i> <?= $row['attendees'] ?> Peserta
                                        </div>
                                    </td>
                                    <td class="p-4 text-sm text-gray-600">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs font-medium">
                                            <?= htmlspecialchars($row['room_name']) ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <?php
                                        $statusClass = match ($row['status']) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-yellow-100 text-yellow-700'
                                        };
                                        $statusIcon = match ($row['status']) {
                                            'approved' => 'fa-check',
                                            'rejected' => 'fa-xmark',
                                            default => 'fa-clock'
                                        };
                                        $labelIndo = match ($row['status']) {
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu'
                                        };
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold <?= $statusClass ?>">
                                            <i class="fa-solid <?= $statusIcon ?>"></i> <?= $labelIndo ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <form action="" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini? Data akan dihapus.');">
                                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="cancel_booking" class="text-red-500 hover:text-red-700 text-xs font-bold border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded transition">
                                                    Batalkan
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-gray-300 text-xs">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden">
                    <?php
                    // Reset pointer data untuk loop kedua
                    mysqli_data_seek($result, 0);
                    ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="p-5 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <div class="bg-blue-50 text-blue-600 font-bold px-2 py-1 rounded text-xs text-center border border-blue-100">
                                        <?= date('d', strtotime($row['event_date'])) ?><br>
                                        <?= date('M', strtotime($row['event_date'])) ?>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Jam</p>
                                        <p class="text-xs font-mono font-bold text-gray-700">
                                            <?= date('H:i', strtotime($row['start_time'])) ?>
                                        </p>
                                    </div>
                                </div>
                                <?php
                                $statusClass = match ($row['status']) {
                                    'approved' => 'text-green-600 bg-green-50 border-green-200',
                                    'rejected' => 'text-red-600 bg-red-50 border-red-200',
                                    default => 'text-yellow-600 bg-yellow-50 border-yellow-200'
                                };
                                ?>
                                <span class="text-xs font-bold px-2 py-1 rounded border <?= $statusClass ?> capitalize">
                                    <?= $row['status'] == 'approved' ? 'Disetujui' : ($row['status'] == 'rejected' ? 'Ditolak' : 'Menunggu') ?>
                                </span>
                            </div>

                            <h3 class="font-bold text-gray-800 text-base mb-1"><?= htmlspecialchars($row['event_name']) ?></h3>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p><i class="fa-solid fa-location-dot w-5 text-center text-umku"></i> <?= htmlspecialchars($row['room_name']) ?></p>
                                <p><i class="fa-solid fa-users w-5 text-center text-umku"></i> <?= $row['attendees'] ?> Peserta</p>
                            </div>

                            <?php if ($row['status'] == 'pending'): ?>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-end">
                                    <form action="" method="POST" onsubmit="return confirm('Batalkan pengajuan ini?');" class="w-full">
                                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="cancel_booking" class="w-full text-center text-red-600 hover:text-white hover:bg-red-600 border border-red-200 bg-red-50 text-sm font-semibold py-2 rounded-lg transition">
                                            Batalkan Pengajuan
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                    <div class="bg-indigo-50 text-umku rounded-full p-6 mb-4">
                        <i class="fa-solid fa-clipboard-list text-4xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Belum ada riwayat</h3>
                    <p class="text-gray-500 max-w-sm mt-1 mb-6">
                        Anda belum memiliki riwayat peminjaman dengan status
                        <span class="font-bold">"<?= ucfirst($filter_status == 'all' ? 'Semua' : $filter_status) ?>"</span>.
                    </p>
                    <a href="book_room.php" class="px-6 py-2 bg-umku text-white rounded-lg font-medium hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                        Buat Pengajuan Baru
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>
</body>

</html>