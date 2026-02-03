<?php
require_once '../config/database.php';
require_once '../config/session.php';

// Hanya Admin yang bisa akses
checkAccess(['Admin']);

if (!isset($_GET['id'])) {
    header('Location: user_daftar.php');
    exit;
}

$id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $level = $_POST['level'];
    $status = $_POST['status'];
    $password = $_POST['password'];
    
    // Update query
    if (!empty($password)) {
        // Update dengan password baru
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET 
                  username = ?, 
                  nama_lengkap = ?, 
                  level = ?, 
                  status = ?,
                  password = ?
                  WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssssi", $username, $nama_lengkap, $level, $status, $hashed_password, $id);
    } else {
        // Update tanpa ganti password
        $query = "UPDATE users SET 
                  username = ?, 
                  nama_lengkap = ?, 
                  level = ?, 
                  status = ?
                  WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ssssi", $username, $nama_lengkap, $level, $status, $id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'User berhasil diupdate!';
        header('Location: user_daftar.php');
        exit;
    } else {
        $error = 'Gagal mengupdate user. Username mungkin sudah ada.';
    }
}

// Get user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header('Location: user_daftar.php');
    exit;
}

// Jangan izinkan edit diri sendiri
if ($user['id'] == $_SESSION['user_id']) {
    $_SESSION['error'] = 'Tidak dapat mengedit akun sendiri!';
    header('Location: user_daftar.php');
    exit;
}

include '../includes/header.php';
include '../includes/navigation.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit"></i> Edit User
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
                                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru (Opsional)</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   minlength="6">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti password</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                   value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="Petugas" <?php echo $user['level'] == 'Petugas' ? 'selected' : ''; ?>>Petugas</option>
                                <option value="Admin" <?php echo $user['level'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="Owner" <?php echo $user['level'] == 'Owner' ? 'selected' : ''; ?>>Owner</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif" <?php echo $user['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo $user['status'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update User
                            </button>
                            <a href="user_daftar.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>