<?php
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM kendaraan WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: ../index.php');
    exit;
}

$kendaraan = $result->fetch_assoc();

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
                <div class="card-header bg-warning">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Edit Data Kendaraan
                    </h4>
                </div>
                <div class="card-body">
                    <form action="proses.php" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $kendaraan['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="nomor_plat" class="form-label">Nomor Plat</label>
                            <input type="text" class="form-control" id="nomor_plat" name="nomor_plat" 
                                   value="<?php echo htmlspecialchars($kendaraan['nomor_plat']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="Mobil" <?php echo $kendaraan['jenis_kendaraan'] == 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
                                <option value="Motor" <?php echo $kendaraan['jenis_kendaraan'] == 'Motor' ? 'selected' : ''; ?>>Motor</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Masuk" <?php echo $kendaraan['status'] == 'Masuk' ? 'selected' : ''; ?>>Masuk</option>
                                <option value="Keluar" <?php echo $kendaraan['status'] == 'Keluar' ? 'selected' : ''; ?>>Keluar</option>
                            </select>
                        </div>
                        
                        <?php if ($kendaraan['status'] == 'Keluar'): ?>
                        <div class="mb-3">
                            <label for="biaya" class="form-label">Biaya Parkir</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="biaya" name="biaya" 
                                       value="<?php echo $kendaraan['biaya']; ?>" min="0" step="1000">
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update Data
                            </button>
                            <a href="../index.php" class="btn btn-secondary btn-lg">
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