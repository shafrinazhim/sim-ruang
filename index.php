<?php
// 1. Include Konfigurasi & Komponen
include 'components/header.php';
include 'components/navbar.php';

// 2. Logika PHP: Ambil Data Jadwal
// Hanya ambil yang statusnya 'approved' dan tanggalnya hari ini atau masa depan
$query_sql = "SELECT b.*, r.name as room_name, u.name as organizer, r.location
              FROM bookings b
              JOIN rooms r ON b.room_id = r.id
              JOIN users u ON b.user_id = u.id
              WHERE b.status = 'approved' AND b.event_date >= CURDATE()
              ORDER BY b.event_date ASC, b.start_time ASC";

$result = mysqli_query($conn, $query_sql);

// 3. Fungsi Helper: Format Tanggal Indonesia
function tgl_indo($tanggal){
    $bulan = array (
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    
    // Mencari nama hari
    $hari = date('l', strtotime($tanggal));
    $nama_hari = match($hari) {
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat',
        'Saturday' => 'Sabtu', default => 'Hari'
    };

    return $nama_hari . ', ' . $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>

<div class="relative bg-umku text-white pt-16 pb-24 overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-20">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-blue-400 blur-3xl"></div>
        <div class="absolute top-1/2 right-0 w-64 h-64 rounded-full bg-indigo-300 blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-5xl font-bold mb-4 tracking-tight">
            Jadwal Penggunaan Ruangan
        </h1>
        <p class="text-lg md:text-xl text-indigo-100 max-w-2xl mx-auto">
            Universitas Muhammadiyah Kudus
        </p>
        
        <div class="mt-8 max-w-xl mx-auto relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-search text-gray-400"></i>
            </div>
            <input type="text" id="searchInput" placeholder="Cari kegiatan, ruangan, atau organisasi..." 
                class="block w-full pl-10 pr-3 py-4 border-none rounded-full text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-indigo-300 shadow-lg text-sm md:text-base">
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10 mb-12">
    
    <div class="bg-white rounded-xl shadow-xl overflow-hidden min-h-[400px]">
        
        <div class="hidden md:grid grid-cols-12 gap-4 bg-gray-50 border-b border-gray-200 p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider">
            <div class="col-span-3">Waktu & Tanggal</div>
            <div class="col-span-4">Nama Kegiatan</div>
            <div class="col-span-3">Lokasi Ruangan</div>
            <div class="col-span-2 text-center">Penyelenggara</div>
        </div>

        <div id="scheduleList">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    
                    <div class="search-item hidden md:grid grid-cols-12 gap-4 p-4 border-b border-gray-100 hover:bg-gray-50 transition items-center group">
                        <div class="col-span-3">
                            <div class="flex items-start gap-3">
                                <div class="bg-blue-100 text-blue-600 rounded-lg p-2 text-center min-w-[50px]">
                                    <span class="block text-xl font-bold leading-none"><?= date('d', strtotime($row['event_date'])) ?></span>
                                    <span class="block text-xs uppercase"><?= date('M', strtotime($row['event_date'])) ?></span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900"><?= tgl_indo($row['event_date']) ?></p>
                                    <p class="text-sm text-gray-500">
                                        <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?> WIB
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-4">
                            <p class="text-base font-semibold text-gray-800 group-hover:text-umku transition">
                                <?= htmlspecialchars($row['event_name']) ?>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fa-solid fa-users mr-1"></i> <?= $row['attendees'] ?> Peserta
                            </p>
                        </div>

                        <div class="col-span-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                <?= htmlspecialchars($row['room_name']) ?>
                            </span>
                            <p class="text-xs text-gray-400 mt-1 pl-1"><?= $row['location'] ?></p>
                        </div>

                        <div class="col-span-2 text-center">
                            <p class="text-sm font-medium text-gray-700"><?= htmlspecialchars($row['organizer']) ?></p>
                        </div>
                    </div>

                    <div class="search-item md:hidden p-5 border-b border-gray-100 last:border-0 hover:bg-gray-50">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-2">
                                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">
                                    <?= date('d M Y', strtotime($row['event_date'])) ?>
                                </span>
                                <span class="text-xs text-gray-500 font-medium">
                                    <i class="fa-regular fa-clock mr-1"></i> 
                                    <?= date('H:i', strtotime($row['start_time'])) ?> - <?= date('H:i', strtotime($row['end_time'])) ?>
                                </span>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                            <?= htmlspecialchars($row['event_name']) ?>
                        </h3>

                        <div class="grid grid-cols-2 gap-2 mt-3 text-sm">
                            <div class="flex items-center text-gray-600">
                                <i class="fa-solid fa-location-dot w-5 text-center text-umku mr-2"></i>
                                <span><?= htmlspecialchars($row['room_name']) ?></span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fa-solid fa-user-tie w-5 text-center text-umku mr-2"></i>
                                <span class="truncate"><?= htmlspecialchars($row['organizer']) ?></span>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            
            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="bg-gray-100 rounded-full p-6 mb-4">
                        <i class="fa-solid fa-calendar-xmark text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada jadwal kegiatan</h3>
                    <p class="text-gray-500 max-w-sm mt-1">
                        Saat ini belum ada ruangan yang dipesan untuk beberapa hari kedepan.
                    </p>
                    <a href="auth/login.php" class="mt-6 px-6 py-2 bg-umku text-white rounded-lg text-sm font-medium hover:bg-umku-dark transition">
                        Ajukan Peminjaman
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <div id="noResults" class="hidden py-12 text-center text-gray-500">
            <p>Data yang Anda cari tidak ditemukan.</p>
        </div>

    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let items = document.querySelectorAll('.search-item');
        let hasVisibleItems = false;

        items.forEach(function(item) {
            let text = item.textContent.toLowerCase();
            if (text.includes(filter)) {
                item.style.display = ""; // Tampilkan (ikut default CSS)
                // Fix untuk display grid/block responsive
                if (window.innerWidth >= 768) {
                     item.classList.add('md:grid');
                     item.classList.remove('hidden');
                } else {
                     item.classList.remove('hidden');
                }
                hasVisibleItems = true;
            } else {
                item.style.display = "none";
                item.classList.remove('md:grid'); // Pastikan grid hilang
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        let noResultMsg = document.getElementById('noResults');
        if (!hasVisibleItems && items.length > 0) {
            noResultMsg.classList.remove('hidden');
        } else {
            noResultMsg.classList.add('hidden');
        }
    });
</script>

<?php include 'components/footer.php'; ?>