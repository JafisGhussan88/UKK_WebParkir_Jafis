<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../config/auth.php';

// Hanya Admin yang bisa akses
checkAccess(['Admin']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'nama_lengkap' => $_POST['nama_lengkap'],
        'level' => $_POST['level'],
        'status' => $_POST['status']
    ];
    
    if (registerUser($data)) {
        $_SESSION['success'] = 'User berhasil ditambahkan!';
        header('Location: user_daftar.php');
        exit;
    } else {
        $error = 'Gagal menambahkan user. Username mungkin sudah ada.';
    }
}

include '../includes/header.php';
include '../includes/navigation.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus"></i> Tambah User Baru
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="contoh: petugas2, admin2" required>
                            <div class="form-text">Username harus unik dan tidak boleh ada spasi</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   minlength="6" required>
                            <div class="form-text">Minimal 6 karakter</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                   placeholder="Nama lengkap user" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="Petugas" selected>Petugas</option>
                                <option value="Admin">Admin</option>
                                <option value="Owner">Owner</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save"></i> Simpan User
                            </button>
                            <a href="user_daftar.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Password akan di-hash secara otomatis</li>
                        <li>User dengan status <span class="badge bg-secondary">Nonaktif</span> tidak bisa login</li>
                        <li>Pastikan username belum digunakan sebelumnya</li>
                        <li>Default password untuk semua user demo: <code>admin123</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>