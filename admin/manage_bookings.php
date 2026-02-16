<?php
include '../components/header.php';

// 1. CEK SECURITY (Hanya Admin)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

// Inisialisasi Variabel Pesan
$msg_type = "";
$msg_text = "";

// 2. LOGIKA: UPDATE STATUS (APPROVE / REJECT)
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['new_status']; // 'approved' atau 'rejected'

    // Update Query
    $query = "UPDATE bookings SET status = '$new_status' WHERE id = '$booking_id'";

    if (mysqli_query($conn, $query)) {
        $msg_type = "success";
        $action_text = ($new_status == 'approved') ? "disetujui" : "ditolak";
        $msg_text = "Pengajuan berhasil $action_text.";
    } else {
        $msg_type = "error";
        $msg_text = "Gagal memperbarui status: " . mysqli_error($conn);
    }
}

// 3. LOGIKA: FILTER DATA
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'pending'; // Default tampilkan yang Pending
$where_clause = "";

if ($status_filter != 'all') {
    $where_clause = "WHERE b.status = '$status_filter'";
}

// 4. QUERY UTAMA
$query_sql = "SELECT b.*, r.name as room_name, u.name as user_name, u.username as user_nim
              FROM bookings b
              JOIN rooms r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              $where_clause
              ORDER BY b.event_date ASC, b.start_time ASC";

$result = mysqli_query($conn, $query_sql);

// Fungsi Helper Tanggal Indo
function tgl_indo($tanggal)
{
    $bulan = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des');
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>

<div class="flex min-h-screen bg-gray-50">

    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">

        <?php if ($msg_text): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-5 right-5 z-50 px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 text-white transition-all transform duration-500
                 <?= $msg_type == 'success' ? 'bg-green-600' : 'bg-red-600' ?>">
                <i class="fa-solid <?= $msg_type == 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> text-xl"></i>
                <div>
                    <h4 class="font-bold"><?= $msg_type == 'success' ? 'Sukses' : 'Gagal' ?></h4>
                    <p class="text-sm"><?= $msg_text ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Peminjaman</h1>
                <p class="text-gray-500 text-sm">Persetujuan dan pemantauan jadwal ruangan.</p>
            </div>

            <div class="flex gap-3">
                <div class="bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm text-center">
                    <span class="block text-xs text-gray-400 uppercase font-bold">Total</span>
                    <span class="block font-bold text-indigo-600"><?= mysqli_num_rows($result) ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-t-xl border-b border-gray-200 px-4 md:px-6 pt-4 flex space-x-6 overflow-x-auto no-scrollbar">
            <?php
            $tabs = [
                'pending' => 'Menunggu',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
                'all' => 'Semua Data'
            ];
            foreach ($tabs as $key => $label):
                $isActive = ($status_filter == $key);
            ?>
                <a href="?status=<?= $key ?>"
                    class="pb-3 border-b-2 font-medium text-sm transition-colors whitespace-nowrap 
               <?= $isActive ? 'border-umku text-umku' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?>">
                    <?= $label ?>
                    <?php if ($key == 'pending'): ?>
                        <span class="ml-1 bg-yellow-100 text-yellow-600 text-[10px] px-1.5 py-0.5 rounded-full">!</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="bg-white rounded-b-xl shadow-sm border border-t-0 border-gray-100 overflow-hidden min-h-[400px]">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-4 font-semibold">Tgl & Waktu</th>
                                <th class="p-4 font-semibold">Peminjam</th>
                                <th class="p-4 font-semibold">Detail Acara</th>
                                <th class="p-4 font-semibold">Ruangan</th>
                                <th class="p-4 font-semibold text-center">Status</th>
                                <th class="p-4 font-semibold text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition group">

                                    <td class="p-4">
                                        <div class="flex items-center gap-2">
                                            <div class="bg-gray-100 text-gray-600 rounded px-2 py-1 text-center min-w-[40px]">
                                                <span class="block text-sm font-bold"><?= date('d', strtotime($row['event_date'])) ?></span>
                                                <span class="block text-[10px] uppercase"><?= date('M', strtotime($row['event_date'])) ?></span>
                                            </div>
                                            <div>
                                                <p class="text-xs font-mono text-gray-500"><?= date('H:i', strtotime($row['start_time'])) ?></p>
                                                <p class="text-xs font-mono text-gray-500"><?= date('H:i', strtotime($row['end_time'])) ?></p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="p-4">
                                        <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($row['user_name']) ?></p>
                                        <p class="text-xs text-gray-500"><?= htmlspecialchars($row['user_nim']) ?></p>
                                    </td>

                                    <td class="p-4 max-w-xs">
                                        <p class="text-sm text-gray-800 font-medium truncate" title="<?= htmlspecialchars($row['event_name']) ?>">
                                            <?= htmlspecialchars($row['event_name']) ?>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fa-solid fa-users mr-1"></i> <?= $row['attendees'] ?> Org
                                        </p>
                                        <?php if (!empty($row['keterangan'])): ?>
                                            <p class="text-[10px] text-gray-400 italic mt-1 truncate max-w-[150px]" title="<?= htmlspecialchars($row['keterangan']) ?>">
                                                "<?= htmlspecialchars($row['keterangan']) ?>"
                                            </p>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-indigo-50 text-indigo-700 text-xs font-medium border border-indigo-100">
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
                                        $labelIndo = match ($row['status']) {
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu'
                                        };
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide <?= $statusClass ?>">
                                            <?= $labelIndo ?>
                                        </span>
                                    </td>

                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <form method="POST" onsubmit="return confirm('Setujui peminjaman ini? Pastikan tidak ada jadwal bentrok.');">
                                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="new_status" value="approved">
                                                    <button type="submit" name="update_status" class="w-8 h-8 rounded bg-green-50 text-green-600 hover:bg-green-500 hover:text-white transition flex items-center justify-center" title="Terima">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                </form>

                                                <form method="POST" onsubmit="return confirm('Tolak peminjaman ini?');">
                                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="new_status" value="rejected">
                                                    <button type="submit" name="update_status" class="w-8 h-8 rounded bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition flex items-center justify-center" title="Tolak">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form method="POST" onsubmit="return confirm('Kembalikan status jadi pending?');">
                                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="new_status" value="pending">
                                                    <button type="submit" name="update_status" class="text-xs text-gray-400 hover:text-umku underline">
                                                        Reset
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden">
                    <?php mysqli_data_seek($result, 0); ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="p-5 border-b border-gray-100 last:border-0 hover:bg-gray-50">

                            <div class="flex justify-between items-start mb-3">
                                <div class="flex gap-3">
                                    <div class="bg-gray-100 rounded p-2 text-center min-w-[50px]">
                                        <span class="block text-sm font-bold text-gray-700"><?= date('d', strtotime($row['event_date'])) ?></span>
                                        <span class="block text-[10px] uppercase text-gray-500"><?= date('M', strtotime($row['event_date'])) ?></span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 text-sm line-clamp-1"><?= htmlspecialchars($row['event_name']) ?></h3>
                                        <p class="text-xs text-gray-500"><?= htmlspecialchars($row['user_name']) ?></p>
                                    </div>
                                </div>
                                <?php
                                $statusClass = match ($row['status']) {
                                    'approved' => 'text-green-600 bg-green-50 border-green-200',
                                    'rejected' => 'text-red-600 bg-red-50 border-red-200',
                                    default => 'text-yellow-600 bg-yellow-50 border-yellow-200'
                                };
                                ?>
                                <span class="text-[10px] font-bold px-2 py-1 rounded border <?= $statusClass ?> uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 mb-4 bg-gray-50 p-3 rounded-lg">
                                <div>
                                    <i class="fa-regular fa-clock text-umku mr-1"></i>
                                    <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?>
                                </div>
                                <div>
                                    <i class="fa-solid fa-location-dot text-umku mr-1"></i>
                                    <?= htmlspecialchars($row['room_name']) ?>
                                </div>
                                <?php if (!empty($row['keterangan'])): ?>
                                    <div class="col-span-2 text-gray-400 italic">
                                        "<?= htmlspecialchars($row['keterangan']) ?>"
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($row['status'] == 'pending'): ?>
                                <div class="flex gap-3">
                                    <form method="POST" class="flex-1" onsubmit="return confirm('Tolak pengajuan ini?');">
                                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="new_status" value="rejected">
                                        <button type="submit" name="update_status" class="w-full py-2 bg-white border border-red-200 text-red-600 rounded-lg text-sm font-bold hover:bg-red-50 transition">
                                            Tolak
                                        </button>
                                    </form>
                                    <form method="POST" class="flex-1" onsubmit="return confirm('Setujui pengajuan ini?');">
                                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="new_status" value="approved">
                                        <button type="submit" name="update_status" class="w-full py-2 bg-umku text-white rounded-lg text-sm font-bold hover:bg-umku-dark shadow-md shadow-indigo-200 transition">
                                            Setujui
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div class="text-center">
                                    <form method="POST" onsubmit="return confirm('Reset status jadi pending?');">
                                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="new_status" value="pending">
                                        <button type="submit" name="update_status" class="text-xs text-gray-400 underline">Batalkan Keputusan (Reset)</button>
                                    </form>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
                    <div class="bg-gray-100 rounded-full p-6 mb-4 text-gray-300">
                        <i class="fa-solid fa-clipboard-check text-4xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Tidak ada data</h3>
                    <p class="text-gray-500 mt-1">
                        Tidak ada pengajuan dengan status <span class="font-bold text-gray-700">"<?= ucfirst($status_filter) ?>"</span> saat ini.
                    </p>
                    <?php if ($status_filter != 'all'): ?>
                        <a href="?status=all" class="mt-4 text-umku font-medium hover:underline">Lihat Semua Data →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>
</body>

</html>