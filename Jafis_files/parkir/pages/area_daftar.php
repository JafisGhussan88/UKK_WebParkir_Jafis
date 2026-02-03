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

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-map-marker-alt text-success"></i> Daftar Area Parkir
    </h1>
    
    <?php
    // Handle delete
    if (isset($_GET['hapus']) && isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM area_parkir WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Area parkir berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
    }
?>



    
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-list"></i> Data Area Parkir
            </h4>
            <a href="area_tambah.php" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Tambah Area
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Area</th>
                            <th>Jenis Kendaraan</th>
                            <th>Kapasitas</th>
                            <th>Tersedia</th>
                            <th>Terisi</th>
                            <th>Persentase</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM area_parkir ORDER BY nama_area";
                        $result = $koneksi->query($query);
                        $no = 1;
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $terisi = $row['kapasitas'] - $row['tersedia'];
                                $persentase = ($terisi / $row['kapasitas']) * 100;
                                
                                // Warna berdasarkan persentase terisi
                                if ($persentase >= 90) {
                                    $progress_class = 'bg-danger';
                                } elseif ($persentase >= 70) {
                                    $progress_class = 'bg-warning';
                                } else {
                                    $progress_class = 'bg-success';
                                }
                                
                                $status_badge = $row['status'] == 'Aktif' ? 'success' : 'secondary';
                                
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['nama_area']) . "</strong></td>";
                                echo "<td>";
                                if ($row['jenis_kendaraan'] == 'Mobil') {
                                    echo '<i class="fas fa-car text-primary"></i> Mobil';
                                } elseif ($row['jenis_kendaraan'] == 'Motor') {
                                    echo '<i class="fas fa-motorcycle text-info"></i> Motor';
                                } else {
                                    echo '<i class="fas fa-shapes text-warning"></i> Semua';
                                }
                                echo "</td>";
                                echo "<td>" . $row['kapasitas'] . " slot</td>";
                                echo "<td>" . $row['tersedia'] . " slot</td>";
                                echo "<td>" . $terisi . " slot</td>";
                                echo "<td>
                                        <div class='progress' style='height: 20px;'>
                                            <div class='progress-bar $progress_class' role='progressbar' 
                                                 style='width: " . $persentase . "%'>
                                                " . round($persentase) . "%
                                            </div>
                                        </div>
                                      </td>";
                                echo "<td><span class='badge bg-$status_badge'>" . $row['status'] . "</span></td>";
                                echo "<td>
                                        <a href='area_edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning'>
                                            <i class='fas fa-edit'></i>
                                        </a>
                                        <a href='area_daftar.php?hapus=true&id=" . $row['id'] . "' 
                                           class='btn btn-sm btn-danger' 
                                           onclick=\"return confirm('Hapus area ini? Semua slot akan terhapus!')\">
                                            <i class='fas fa-trash'></i>
                                        </a>
                                        <a href='slot_daftar.php?area_id=" . $row['id'] . "' class='btn btn-sm btn-info'>
                                            <i class='fas fa-th-large'></i> Slot
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9' class='text-center'>Belum ada area parkir</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar"></i> Statistik Area Parkir
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $query = "SELECT 
                                SUM(kapasitas) as total_kapasitas,
                                SUM(tersedia) as total_tersedia,
                                COUNT(*) as total_area
                              FROM area_parkir 
                              WHERE status = 'Aktif'";
                    $result = $koneksi->query($query);
                    $stats = $result->fetch_assoc();
                    
                    $total_terisi = $stats['total_kapasitas'] - $stats['total_tersedia'];
                    $total_persentase = $stats['total_kapasitas'] > 0 ? 
                        ($total_terisi / $stats['total_kapasitas']) * 100 : 0;
                    ?>
                    
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h3><?php echo $stats['total_area']; ?></h3>
                                    <p>Total Area</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h3><?php echo $stats['total_kapasitas']; ?></h3>
                                    <p>Total Kapasitas</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h3><?php echo $total_terisi; ?></h3>
                                    <p>Total Terisi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h3><?php echo round($total_persentase); ?>%</h3>
                                    <p>Kapasitas Terpakai</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>