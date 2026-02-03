<?php
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header('Location: tarif_daftar.php');
    exit;
}

$id = $_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_kendaraan = $_POST['jenis_kendaraan'];
    $tarif_per_jam = $_POST['tarif_per_jam'];
    $tarif_per_hari = $_POST['tarif_per_hari'];
    $status = $_POST['status'];
    
    $query = "UPDATE tarif_parkir SET 
              jenis_kendaraan = ?, 
              tarif_per_jam = ?, 
              tarif_per_hari = ?, 
              status = ? 
              WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sddsi", $jenis_kendaraan, $tarif_per_jam, $tarif_per_hari, $status, $id);
    
    if ($stmt->execute()) {
        header('Location: tarif_daftar.php?status=success&message=Tarif berhasil diupdate');
    } else {
        echo '<div class="alert alert-danger">Gagal mengupdate tarif</div>';
    }
}

// Get tarif data
$query = "SELECT * FROM tarif_parkir WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$tarif = $result->fetch_assoc();

if (!$tarif) {
    header('Location: tarif_daftar.php');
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
                        <i class="fas fa-edit"></i> Edit Tarif Parkir
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="Mobil" <?php echo $tarif['jenis_kendaraan'] == 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
                                <option value="Motor" <?php echo $tarif['jenis_kendaraan'] == 'Motor' ? 'selected' : ''; ?>>Motor</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tarif_per_jam" class="form-label">Tarif per Jam</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="tarif_per_jam" 
                                       name="tarif_per_jam" value="<?php echo $tarif['tarif_per_jam']; ?>" 
                                       min="1000" step="500" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tarif_per_hari" class="form-label">Tarif per Hari (24 jam)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="tarif_per_hari" 
                                       name="tarif_per_hari" value="<?php echo $tarif['tarif_per_hari']; ?>"
                                       min="10000" step="5000">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif" <?php echo $tarif['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo $tarif['status'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update Tarif
                            </button>
                            <a href="tarif_daftar.php" class="btn btn-secondary btn-lg">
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