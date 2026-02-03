<?php
require_once '../config/database.php';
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


<?php

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_area = $_POST['nama_area'];
    $jenis_kendaraan = $_POST['jenis_kendaraan'];
    $kapasitas = $_POST['kapasitas'];
    $status = $_POST['status'];
    
    // Set tersedia sama dengan kapasitas saat pertama dibuat
    $tersedia = $kapasitas;
    
    $query = "INSERT INTO area_parkir (nama_area, jenis_kendaraan, kapasitas, tersedia, status) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssiis", $nama_area, $jenis_kendaraan, $kapasitas, $tersedia, $status);
    
    if ($stmt->execute()) {
        $area_id = $stmt->insert_id;
        
        // Buat slot parkir otomatis
        for ($i = 1; $i <= $kapasitas; $i++) {
            $nomor_slot = $nama_area . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $slot_query = "INSERT INTO slot_parkir (area_id, nomor_slot) VALUES (?, ?)";
            $slot_stmt = $koneksi->prepare($slot_query);
            $slot_stmt->bind_param("is", $area_id, $nomor_slot);
            $slot_stmt->execute();
        }
        
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Area parkir berhasil ditambahkan!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Gagal menambahkan area parkir.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}
?>



<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Tambah Area Parkir Baru
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="nama_area" class="form-label">Nama Area</label>
                            <input type="text" class="form-control" id="nama_area" name="nama_area" 
                                   placeholder="Contoh: Area A, Basement, Lantai 1" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih Jenis Kendaraan</option>
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                                <option value="Semua">Semua (Mobil & Motor)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas Slot</label>
                            <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                                   min="1" max="1000" value="10" required>
                            <div class="form-text">Jumlah slot parkir yang tersedia di area ini</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Area</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif (Tutup Sementara)</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save"></i> Simpan Area Parkir
                            </button>
                            <a href="area_daftar.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-list"></i> Lihat Daftar Area
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>