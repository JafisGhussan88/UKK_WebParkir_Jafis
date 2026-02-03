<?php
require_once '../config/database.php';
include '../includes/header.php';
// include '../includes/navigation.php';

$area_id = $_GET['area_id'] ?? 0;

// Get area information
$area_query = "SELECT * FROM area_parkir WHERE id = ?";
$area_stmt = $koneksi->prepare($area_query);
$area_stmt->bind_param("i", $area_id);
$area_stmt->execute();
$area_result = $area_stmt->get_result();
$area = $area_result->fetch_assoc();

if (!$area) {
    header('Location: area_daftar.php');
    exit;
}

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $slot_id = $_GET['slot_id'] ?? 0;
    
    switch ($action) {
        case 'tambah':
            $nomor_slot = $_POST['nomor_slot'] ?? '';
            if ($nomor_slot) {
                $query = "INSERT INTO slot_parkir (area_id, nomor_slot) VALUES (?, ?)";
                $stmt = $koneksi->prepare($query);
                $stmt->bind_param("is", $area_id, $nomor_slot);
                $stmt->execute();
                
                // Update tersedia count
                $update_query = "UPDATE area_parkir SET 
                                kapasitas = kapasitas + 1,
                                tersedia = tersedia + 1 
                                WHERE id = ?";
                $update_stmt = $koneksi->prepare($update_query);
                $update_stmt->bind_param("i", $area_id);
                $update_stmt->execute();
                
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Slot berhasil ditambahkan!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
            }
            break;
            
        case 'hapus':
            if ($slot_id) {
                // Check if slot is occupied
                $check_query = "SELECT status FROM slot_parkir WHERE id = ?";
                $check_stmt = $koneksi->prepare($check_query);
                $check_stmt->bind_param("i", $slot_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                $slot_data = $check_result->fetch_assoc();
                
                if ($slot_data['status'] != 'Terisi') {
                    $query = "DELETE FROM slot_parkir WHERE id = ?";
                    $stmt = $koneksi->prepare($query);
                    $stmt->bind_param("i", $slot_id);
                    $stmt->execute();
                    
                    // Update tersedia count
                    $update_query = "UPDATE area_parkir SET 
                                    kapasitas = kapasitas - 1,
                                    tersedia = tersedia - 1 
                                    WHERE id = ?";
                    $update_stmt = $koneksi->prepare($update_query);
                    $update_stmt->bind_param("i", $area_id);
                    $update_stmt->execute();
                    
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Slot berhasil dihapus!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Tidak dapat menghapus slot yang sedang terisi!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                }
            }
            break;
            
        case 'update_status':
            $status = $_GET['status'] ?? '';
            if ($slot_id && in_array($status, ['Tersedia', 'Terisi', 'Perbaikan'])) {
                $query = "UPDATE slot_parkir SET status = ? WHERE id = ?";
                $stmt = $koneksi->prepare($query);
                $stmt->bind_param("si", $status, $slot_id);
                $stmt->execute();
                
                // Update tersedia count in area
                if ($status == 'Tersedia') {
                    $update_query = "UPDATE area_parkir SET tersedia = tersedia + 1 WHERE id = ?";
                } elseif ($status == 'Terisi') {
                    $update_query = "UPDATE area_parkir SET tersedia = tersedia - 1 WHERE id = ?";
                } else {
                    $update_query = "UPDATE area_parkir SET tersedia = tersedia - 1 WHERE id = ?";
                }
                
                $update_stmt = $koneksi->prepare($update_query);
                $update_stmt->bind_param("i", $area_id);
                $update_stmt->execute();
                
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Status slot berhasil diupdate!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
            }
            break;
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-parking"></i> Sistem Parkir
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="parkirDropdown" role="button" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-car"></i> Kendaraan
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../pages/tambah.php">Tambah Kendaraan</a></li>
                        <li><a class="dropdown-item" href="../index.php">Daftar Kendaraan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="areaDropdown" role="button" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-map-marker-alt"></i> Area Parkir
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../pages/area_tambah.php">Tambah Area</a></li>
                        <li><a class="dropdown-item" href="../pages/area_daftar.php">Daftar Area</a></li>
                        <li><a class="dropdown-item" href="../pages/slot_daftar.php">Kelola Slot</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../pages/tarif_daftar.php">
                        <i class="fas fa-money-bill-wave"></i> Tarif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-th-large text-info"></i> Kelola Slot Parkir
    </h1>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        Area: <?php echo htmlspecialchars($area['nama_area']); ?> 
                        <span class="badge bg-light text-dark"><?php echo $area['jenis_kendaraan']; ?></span>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h5>Kapasitas</h5>
                                    <h3><?php echo $area['kapasitas']; ?></h3>
                                    <p>Total Slot</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5>Tersedia</h5>
                                    <h3><?php echo $area['tersedia']; ?></h3>
                                    <p>Slot Kosong</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h5>Terisi</h5>
                                    <h3><?php echo $area['kapasitas'] - $area['tersedia']; ?></h3>
                                    <p>Slot Terpakai</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h5>Status</h5>
                                    <h3><?php echo $area['status']; ?></h3>
                                    <p>Area Parkir</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Form Tambah Slot -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus"></i> Tambah Slot Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="?area_id=<?php echo $area_id; ?>&action=tambah" class="row g-3">
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="nomor_slot" 
                                   placeholder="Contoh: A-21, B-15, C-07" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> Tambah Slot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Daftar Slot -->
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-th"></i> Daftar Slot Parkir
            </h4>
            <a href="area_daftar.php" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Area
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <?php
                $query = "SELECT s.*, k.nomor_plat, k.jenis_kendaraan 
                          FROM slot_parkir s 
                          LEFT JOIN kendaraan k ON s.kendaraan_id = k.id 
                          WHERE s.area_id = ? 
                          ORDER BY s.nomor_slot";
                $stmt = $koneksi->prepare($query);
                $stmt->bind_param("i", $area_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    while ($slot = $result->fetch_assoc()) {
                        // Determine card color based on status
                        if ($slot['status'] == 'Tersedia') {
                            $card_class = 'bg-success text-white';
                            $icon = 'fa-square';
                        } elseif ($slot['status'] == 'Terisi') {
                            $card_class = 'bg-danger text-white';
                            $icon = 'fa-car';
                        } else {
                            $card_class = 'bg-warning text-dark';
                            $icon = 'fa-tools';
                        }
                        ?>
                        <div class="col-md-2 mb-3">
                            <div class="card <?php echo $card_class; ?> slot-card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">
                                        <i class="fas <?php echo $icon; ?>"></i><br>
                                        <?php echo htmlspecialchars($slot['nomor_slot']); ?>
                                    </h5>
                                    
                                    <?php if ($slot['status'] == 'Terisi'): ?>
                                        <p class="mb-1">
                                            <small>
                                                <i class="fas fa-car"></i> 
                                                <?php echo substr($slot['nomor_plat'], 0, 10); ?>
                                            </small>
                                        </p>
                                        <p class="mb-2">
                                            <small>
                                                <i class="fas fa-tag"></i> 
                                                <?php echo $slot['jenis_kendaraan']; ?>
                                            </small>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <p class="mb-0">
                                        <span class="badge bg-light text-dark">
                                            <?php echo $slot['status']; ?>
                                        </span>
                                    </p>
                                    
                                    <div class="btn-group mt-2" role="group">
                                        <?php if ($slot['status'] == 'Tersedia'): ?>
                                            <a href="?area_id=<?php echo $area_id; ?>&action=update_status&slot_id=<?php echo $slot['id']; ?>&status=Terisi" 
                                               class="btn btn-sm btn-light" title="Set Terisi">
                                                <i class="fas fa-car"></i>
                                            </a>
                                        <?php elseif ($slot['status'] == 'Terisi'): ?>
                                            <a href="?area_id=<?php echo $area_id; ?>&action=update_status&slot_id=<?php echo $slot['id']; ?>&status=Tersedia" 
                                               class="btn btn-sm btn-light" title="Set Tersedia">
                                                <i class="fas fa-square"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="?area_id=<?php echo $area_id; ?>&action=update_status&slot_id=<?php echo $slot['id']; ?>&status=Perbaikan" 
                                           class="btn btn-sm btn-light" title="Set Perbaikan">
                                            <i class="fas fa-tools"></i>
                                        </a>
                                        
                                        <?php if ($slot['status'] != 'Terisi'): ?>
                                            <a href="?area_id=<?php echo $area_id; ?>&action=hapus&slot_id=<?php echo $slot['id']; ?>" 
                                               class="btn btn-sm btn-light" 
                                               onclick="return confirm('Hapus slot <?php echo $slot['nomor_slot']; ?>?')"
                                               title="Hapus Slot">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="col-12 text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4>Belum ada slot parkir</h4>
                            <p>Tambahkan slot baru menggunakan form di atas</p>
                          </div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<style>
.slot-card {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.slot-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.slot-card .btn-group {
    opacity: 0;
    transition: opacity 0.3s;
}
.slot-card:hover .btn-group {
    opacity: 1;
}
</style>

<?php include '../includes/footer.php'; ?>