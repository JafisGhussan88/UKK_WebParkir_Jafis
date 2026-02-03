<?php
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header('Location: area_daftar.php');
    exit;
}

$id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_area = $_POST['nama_area'];
    $jenis_kendaraan = $_POST['jenis_kendaraan'];
    $status = $_POST['status'];
    
    $query = "UPDATE area_parkir SET 
              nama_area = ?, 
              jenis_kendaraan = ?, 
              status = ? 
              WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sssi", $nama_area, $jenis_kendaraan, $status, $id);
    
    if ($stmt->execute()) {
        header('Location: area_daftar.php?status=success&message=Area berhasil diupdate');
    } else {
        echo '<div class="alert alert-danger">Gagal mengupdate area</div>';
    }
}

// Get area data
$query = "SELECT * FROM area_parkir WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$area = $result->fetch_assoc();

if (!$area) {
    header('Location: area_daftar.php');
    exit;
}

include '../includes/header.php';
// include '../includes/navigation.php';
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
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Edit Area Parkir
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="nama_area" class="form-label">Nama Area</label>
                            <input type="text" class="form-control" id="nama_area" name="nama_area" 
                                   value="<?php echo htmlspecialchars($area['nama_area']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="Mobil" <?php echo $area['jenis_kendaraan'] == 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
                                <option value="Motor" <?php echo $area['jenis_kendaraan'] == 'Motor' ? 'selected' : ''; ?>>Motor</option>
                                <option value="Semua" <?php echo $area['jenis_kendaraan'] == 'Semua' ? 'selected' : ''; ?>>Semua (Mobil & Motor)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas</label>
                            <input type="text" class="form-control" id="kapasitas" 
                                   value="<?php echo $area['kapasitas']; ?> slot" disabled>
                            <div class="form-text">Kapasitas tidak dapat diubah untuk menjaga konsistensi data slot.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tersedia" class="form-label">Slot Tersedia</label>
                            <input type="text" class="form-control" id="tersedia" 
                                   value="<?php echo $area['tersedia']; ?> slot" disabled>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Area</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif" <?php echo $area['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo $area['status'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update Area
                            </button>
                            <a href="area_daftar.php" class="btn btn-secondary btn-lg">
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