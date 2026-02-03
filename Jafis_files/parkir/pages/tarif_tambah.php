<?php
require_once '../config/database.php';
include '../includes/header.php';
// include '../includes/navigation.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_kendaraan = $_POST['jenis_kendaraan'];
    $tarif_per_jam = $_POST['tarif_per_jam'];
    $tarif_per_hari = $_POST['tarif_per_hari'];
    $status = $_POST['status'];
    
    // Check if jenis kendaraan already exists
    $check_query = "SELECT id FROM tarif_parkir WHERE jenis_kendaraan = ?";
    $check_stmt = $koneksi->prepare($check_query);
    $check_stmt->bind_param("s", $jenis_kendaraan);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                Tarif untuk ' . $jenis_kendaraan . ' sudah ada. Silakan edit tarif yang sudah ada.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    } else {
        $query = "INSERT INTO tarif_parkir (jenis_kendaraan, tarif_per_jam, tarif_per_hari, status) 
                  VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sdds", $jenis_kendaraan, $tarif_per_jam, $tarif_per_hari, $status);
        
        if ($stmt->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Tarif berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gagal menambahkan tarif.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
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
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Tambah Tarif Parkir Baru
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih Jenis Kendaraan</option>
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tarif_per_jam" class="form-label">Tarif per Jam</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="tarif_per_jam" 
                                       name="tarif_per_jam" min="1000" step="500" required>
                            </div>
                            <div class="form-text">Biaya per jam parkir</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tarif_per_hari" class="form-label">Tarif per Hari (24 jam)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="tarif_per_hari" 
                                       name="tarif_per_hari" min="10000" step="5000">
                            </div>
                            <div class="form-text">Biaya untuk 24 jam parkir (boleh dikosongkan)</div>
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
                                <i class="fas fa-save"></i> Simpan Tarif
                            </button>
                            <a href="tarif_daftar.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-list"></i> Lihat Daftar Tarif
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate daily rate (optional)
document.getElementById('tarif_per_jam').addEventListener('input', function() {
    const tarifPerJam = parseFloat(this.value) || 0;
    const tarifPerHariInput = document.getElementById('tarif_per_hari');
    
    if (tarifPerJam > 0 && !tarifPerHariInput.value) {
        // Set daily rate as 10x hourly rate (can be adjusted)
        tarifPerHariInput.value = tarifPerJam * 10;
    }
});
</script>

<?php include '../includes/footer.php'; ?>