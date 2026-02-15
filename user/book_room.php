<?php
include '../components/header.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

// Ambil Data Ruangan untuk Dropdown
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY name ASC");

// Inisialisasi Variabel Pesan
$msg_type = ""; // 'success' atau 'error'
$msg_text = "";

// LOGIKA PROSES SUBMIT
if (isset($_POST['submit_booking'])) {
    $user_id    = $_SESSION['user_id'];
    $room_id    = $_POST['room_id'];
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $event_date = $_POST['event_date'];
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    $attendees  = $_POST['attendees'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // 1. Validasi Input Dasar
    if ($start_time >= $end_time) {
        $msg_type = "error";
        $msg_text = "Waktu selesai harus lebih besar dari waktu mulai!";
    } elseif ($event_date < date('Y-m-d')) {
        $msg_type = "error";
        $msg_text = "Tidak bisa meminjam untuk tanggal lampau!";
    } else {
        // 2. CEK BENTROK JADWAL (CONFLICT CHECK)
        // Cari booking lain di ruangan yg sama, tgl sama, dan jam bertabrakan
        // (Kecuali yang statusnya 'rejected')
        $cek_bentrok = mysqli_query($conn, "SELECT * FROM bookings 
            WHERE room_id = '$room_id' 
            AND event_date = '$event_date' 
            AND status != 'rejected'
            AND (
                (start_time < '$end_time' AND end_time > '$start_time')
            )");

        if (mysqli_num_rows($cek_bentrok) > 0) {
            $msg_type = "error";
            $msg_text = "Maaf, ruangan tersebut sudah terisi pada jam yang dipilih.";
        } else {
            // 3. Insert ke Database
            $query_insert = "INSERT INTO bookings (user_id, room_id, event_name, event_date, start_time, end_time, attendees, keterangan, status) 
                             VALUES ('$user_id', '$room_id', '$event_name', '$event_date', '$start_time', '$end_time', '$attendees', '$keterangan', 'pending')";
            
            if (mysqli_query($conn, $query_insert)) {
                $msg_type = "success";
                $msg_text = "Pengajuan berhasil dikirim! Silakan tunggu persetujuan Admin.";
            } else {
                $msg_type = "error";
                $msg_text = "Gagal menyimpan: " . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="flex min-h-screen bg-gray-50">
    
    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">
        
        <?php if ($msg_text): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                 class="fixed top-5 right-5 z-50 transform transition-all duration-500 px-6 py-4 rounded-lg shadow-lg flex items-center gap-3
                 <?= $msg_type == 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white' ?>">
                
                <i class="fa-solid <?= $msg_type == 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> text-xl"></i>
                <div>
                    <h4 class="font-bold"><?= $msg_type == 'success' ? 'Berhasil!' : 'Gagal!' ?></h4>
                    <p class="text-sm"><?= $msg_text ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Pinjam Ruangan Baru</h1>
            <p class="text-gray-500 text-sm">Isi formulir berikut untuk mengajukan peminjaman.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-4xl">
            <form action="" method="POST" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kegiatan</label>
                        <input type="text" name="event_name" required placeholder="Contoh: Rapat Kerja BEM"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estimasi Peserta</label>
                        <input type="number" name="attendees" required placeholder="0" min="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Ruangan</label>
                        <div class="relative">
                            <select name="room_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition appearance-none bg-white">
                                <option value="" disabled selected>-- Pilih Lokasi --</option>
                                <?php while ($r = mysqli_fetch_assoc($rooms)): ?>
                                    <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (Kapasitas: <?= $r['capacity'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Acara</label>
                        <input type="date" name="event_date" required min="<?= date('Y-m-d') ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Mulai</label>
                        <input type="time" name="start_time" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Selesai</label>
                        <input type="time" name="end_time" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Tambahan (Opsional)</label>
                    <textarea name="keterangan" rows="3" placeholder="Contoh: Butuh sound system, proyektor, dll."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-umku focus:border-umku outline-none transition"></textarea>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                    <a href="dashboard.php" class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-100 font-medium transition">
                        Batal
                    </a>
                    <button type="submit" name="submit_booking" class="px-6 py-2 bg-umku text-white rounded-lg font-bold hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pengajuan
                    </button>
                </div>

            </form>
        </div>
    </main>
</div>
</body>
</html>