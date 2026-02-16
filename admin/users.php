<?php
include '../components/header.php';

// 1. CEK KEAMANAN (Hanya Admin)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location='../auth/login.php';</script>";
    exit;
}

// Inisialisasi Pesan Alert
$msg_type = "";
$msg_text = "";

// 2. LOGIKA PHP: TAMBAH USER (CREATE)
if (isset($_POST['add_user'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = $_POST['role'];

    // Cek username kembar
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $msg_type = "error";
        $msg_text = "Username/NIM sudah digunakan!";
    } else {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (name, username, password, role) VALUES ('$name', '$username', '$pass_hash', '$role')";
        
        if (mysqli_query($conn, $query)) {
            $msg_type = "success";
            $msg_text = "User baru berhasil ditambahkan!";
        } else {
            $msg_type = "error";
            $msg_text = "Gagal: " . mysqli_error($conn);
        }
    }
}

// 3. LOGIKA PHP: EDIT USER (UPDATE)
if (isset($_POST['edit_user'])) {
    $id       = $_POST['id'];
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role     = $_POST['role'];
    $password = $_POST['password']; // Opsional (jika diisi maka ganti password)

    // Query Update Dasar
    $query_str = "UPDATE users SET name='$name', username='$username', role='$role'";

    // Jika password diisi, update password juga
    if (!empty($password)) {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $query_str .= ", password='$pass_hash'";
    }

    $query_str .= " WHERE id='$id'";

    if (mysqli_query($conn, $query_str)) {
        $msg_type = "success";
        $msg_text = "Data user berhasil diperbarui!";
    } else {
        $msg_type = "error";
        $msg_text = "Gagal update: " . mysqli_error($conn);
    }
}

// 4. LOGIKA PHP: HAPUS USER (DELETE)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    // Cegah hapus diri sendiri
    if ($id == $_SESSION['user_id']) {
        $msg_type = "error";
        $msg_text = "Anda tidak bisa menghapus akun sendiri!";
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
        $msg_type = "success";
        $msg_text = "User berhasil dihapus permanently.";
    }
}

// 5. AMBIL DATA USER
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<div class="flex min-h-screen bg-gray-50" x-data="{ openAddModal: false, openEditModal: false, editData: {} }">
    
    <?php include '../components/sidebar.php'; ?>

    <main class="flex-1 md:ml-64 p-4 md:p-8">
        
        <?php if ($msg_text): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                 class="fixed top-5 right-5 z-50 px-6 py-4 rounded-lg shadow-lg text-white flex items-center gap-3
                 <?= $msg_type == 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fa-solid <?= $msg_type == 'success' ? 'fa-check' : 'fa-triangle-exclamation' ?>"></i>
                <div>
                    <h4 class="font-bold text-sm"><?= $msg_type == 'success' ? 'Sukses' : 'Error' ?></h4>
                    <p class="text-xs"><?= $msg_text ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
                <p class="text-gray-500 text-sm">Kelola akun Admin dan Peminjam.</p>
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <input type="text" id="searchInput" placeholder="Cari user..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-umku text-sm">
                    <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                </div>

                <button @click="openAddModal = true" class="bg-umku text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-umku-dark transition shadow-lg shadow-indigo-500/30 whitespace-nowrap">
                    <i class="fa-solid fa-user-plus mr-1"></i> Tambah User
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="p-4 border-b">No</th>
                            <th class="p-4 border-b">Nama Lengkap</th>
                            <th class="p-4 border-b">Username / NIM</th>
                            <th class="p-4 border-b">Role</th>
                            <th class="p-4 border-b">Terdaftar</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="userTable">
                        <?php $no=1; while($u = mysqli_fetch_assoc($users)): ?>
                        <tr class="hover:bg-gray-50 transition search-item">
                            <td class="p-4 text-sm text-gray-500"><?= $no++ ?></td>
                            <td class="p-4 font-semibold text-gray-800 name-col"><?= htmlspecialchars($u['name']) ?></td>
                            <td class="p-4 text-sm text-gray-600 username-col"><?= htmlspecialchars($u['username']) ?></td>
                            <td class="p-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full 
                                    <?= $u['role'] == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>">
                                    <?= strtoupper($u['role']) ?>
                                </span>
                            </td>
                            <td class="p-4 text-xs text-gray-400">
                                <?= date('d/m/Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td class="p-4 flex justify-center gap-2">
                                <button @click="openEditModal = true; editData = {
                                    id: '<?= $u['id'] ?>',
                                    name: '<?= addslashes($u['name']) ?>',
                                    username: '<?= addslashes($u['username']) ?>',
                                    role: '<?= $u['role'] ?>'
                                }" class="w-8 h-8 rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 flex items-center justify-center transition">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>

                                <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete_id=<?= $u['id'] ?>" onclick="return confirm('Yakin ingin menghapus user ini? Data peminjaman mereka juga akan terhapus.')" 
                                   class="w-8 h-8 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <div x-show="openAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="openAddModal = false"></div>
        
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 relative animate-fade-in-down">
                <button @click="openAddModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
                
                <h2 class="text-xl font-bold text-gray-800 mb-4">Tambah User Baru</h2>
                
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username / NIM</label>
                        <input type="text" name="username" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none bg-white">
                            <option value="user">User (Peminjam)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="pt-2">
                        <button type="submit" name="add_user" class="w-full bg-umku text-white font-bold py-2 rounded-lg hover:bg-umku-dark transition">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div x-show="openEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="openEditModal = false"></div>
        
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 relative">
                <button @click="openEditModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
                
                <h2 class="text-xl font-bold text-gray-800 mb-4">Edit User</h2>
                
                <form action="" method="POST" class="space-y-4">
                    <input type="hidden" name="id" x-model="editData.id">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" x-model="editData.name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username / NIM</label>
                        <input type="text" name="username" x-model="editData.username" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reset Password</label>
                        <input type="password" name="password" placeholder="(Biarkan kosong jika tidak diganti)" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none bg-gray-50 placeholder-gray-400">
                        <p class="text-xs text-gray-400 mt-1">*Isi hanya jika ingin mengganti password user ini.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" x-model="editData.role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-umku outline-none bg-white">
                            <option value="user">User (Peminjam)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="pt-2">
                        <button type="submit" name="edit_user" class="w-full bg-yellow-500 text-white font-bold py-2 rounded-lg hover:bg-yellow-600 transition">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#userTable .search-item');
    
    rows.forEach(row => {
        let name = row.querySelector('.name-col').textContent.toLowerCase();
        let user = row.querySelector('.username-col').textContent.toLowerCase();
        
        if (name.includes(filter) || user.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>