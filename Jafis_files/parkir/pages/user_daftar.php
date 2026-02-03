<?php
require_once '../config/database.php';
require_once '../config/session.php';

// Hanya Admin yang bisa akses
checkAccess(['Admin']);
include '../includes/header.php';
include '../includes/navigation.php';

// Handle delete
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Jangan hapus diri sendiri
    if ($id != $_SESSION['user_id']) {
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'User berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus user!';
        }
    } else {
        $_SESSION['error'] = 'Tidak dapat menghapus akun sendiri!';
    }
    
    header('Location: user_daftar.php');
    exit;
}

// Tampilkan pesan
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            ' . $_SESSION['success'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            ' . $_SESSION['error'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error']);
}
?>

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-users-cog text-primary"></i> Kelola User
    </h1>
    
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-list"></i> Daftar User
            </h4>
            <a href="user_tambah.php" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM users ORDER BY level, username";
                        $result = $koneksi->query($query);
                        $no = 1;
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $level_badge = '';
                                if ($row['level'] == 'Admin') {
                                    $level_badge = 'danger';
                                } elseif ($row['level'] == 'Owner') {
                                    $level_badge = 'warning';
                                } else {
                                    $level_badge = 'success';
                                }
                                
                                $status_badge = $row['status'] == 'Aktif' ? 'success' : 'secondary';
                                
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>";
                                echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                                echo "<td><span class='badge bg-$level_badge'>" . $row['level'] . "</span></td>";
                                echo "<td><span class='badge bg-$status_badge'>" . $row['status'] . "</span></td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['created_at'])) . "</td>";
                                echo "<td>";
                                
                                // Jangan izinkan edit/delete diri sendiri
                                if ($row['id'] != $_SESSION['user_id']) {
                                    echo "<a href='user_edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning'>
                                            <i class='fas fa-edit'></i>
                                          </a> ";
                                    echo "<a href='user_daftar.php?hapus=true&id=" . $row['id'] . "' 
                                           class='btn btn-sm btn-danger' 
                                           onclick=\"return confirm('Hapus user " . htmlspecialchars($row['username']) . "?')\">
                                            <i class='fas fa-trash'></i>
                                          </a>";
                                } else {
                                    echo "<span class='text-muted'><i>Akun aktif</i></span>";
                                }
                                
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>Belum ada user</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                <h5><i class="fas fa-info-circle"></i> Informasi Level Akses:</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-danger mb-3">
                            <div class="card-body">
                                <h6 class="card-title text-danger">
                                    <i class="fas fa-user-shield"></i> Admin
                                </h6>
                                <ul class="small mb-0">
                                    <li>Kelola semua user</li>
                                    <li>Kelola tarif parkir</li>
                                    <li>Kelola area parkir</li>
                                    <li>Akses semua fitur</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-warning mb-3">
                            <div class="card-body">
                                <h6 class="card-title text-warning">
                                    <i class="fas fa-chart-line"></i> Owner
                                </h6>
                                <ul class="small mb-0">
                                    <li>Lihat laporan transaksi</li>
                                    <li>Rekap periode</li>
                                    <li>Monitor pendapatan</li>
                                    <li>Tidak bisa edit data</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success mb-3">
                            <div class="card-body">
                                <h6 class="card-title text-success">
                                    <i class="fas fa-user-tie"></i> Petugas
                                </h6>
                                <ul class="small mb-0">
                                    <li>Tambah kendaraan</li>
                                    <li>Proses transaksi</li>
                                    <li>Cetak struk</li>
                                    <li>Akses terbatas</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>