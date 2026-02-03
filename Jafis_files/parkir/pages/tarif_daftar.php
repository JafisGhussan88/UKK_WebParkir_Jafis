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
        <i class="fas fa-money-bill-wave text-success"></i> Tarif Parkir
    </h1>
    
    <?php
    // Handle delete
    if (isset($_GET['hapus']) && isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM tarif_parkir WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Tarif berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
    }
    ?>
    
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-list"></i> Daftar Tarif
            </h4>
            <a href="tarif_tambah.php" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Tambah Tarif
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Jenis Kendaraan</th>
                            <th>Tarif per Jam</th>
                            <th>Tarif per Hari (24 jam)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM tarif_parkir ORDER BY jenis_kendaraan";
                        $result = $koneksi->query($query);
                        $no = 1;
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['status'] == 'Aktif' ? 'success' : 'secondary';
                                
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>";
                                if ($row['jenis_kendaraan'] == 'Mobil') {
                                    echo '<i class="fas fa-car text-primary"></i> Mobil';
                                } else {
                                    echo '<i class="fas fa-motorcycle text-info"></i> Motor';
                                }
                                echo "</td>";
                                echo "<td>Rp " . number_format($row['tarif_per_jam'], 0, ',', '.') . "</td>";
                                echo "<td>Rp " . number_format($row['tarif_per_hari'], 0, ',', '.') . "</td>";
                                echo "<td><span class='badge bg-$status_badge'>" . $row['status'] . "</span></td>";
                                echo "<td>
                                        <a href='tarif_edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning'>
                                            <i class='fas fa-edit'></i>
                                        </a>
                                        <a href='tarif_daftar.php?hapus=true&id=" . $row['id'] . "' 
                                           class='btn btn-sm btn-danger' 
                                           onclick=\"return confirm('Hapus tarif ini?')\">
                                            <i class='fas fa-trash'></i>
                                        </a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>Belum ada data tarif</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-calculator"></i> Kalkulator Parkir
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jenis Kendaraan</label>
                        <select class="form-select" id="kalkulator_jenis">
                            <option value="">Pilih Jenis</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor">Motor</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Lama Parkir (jam)</label>
                        <input type="number" class="form-control" id="kalkulator_jam" min="1" value="2">
                    </div>
                </div>
            </div>
            <button onclick="hitungTarif()" class="btn btn-primary">
                <i class="fas fa-calculator"></i> Hitung Biaya
            </button>
            
            <div id="hasil_kalkulator" class="mt-3" style="display: none;">
                <div class="alert alert-info">
                    <h5>Hasil Perhitungan</h5>
                    <p>Jenis Kendaraan: <span id="hasil_jenis"></span></p>
                    <p>Lama Parkir: <span id="hasil_jam"></span> jam</p>
                    <p>Biaya Parkir: <span id="hasil_biaya" class="fw-bold"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hitungTarif() {
    const jenis = document.getElementById('kalkulator_jenis').value;
    const jam = document.getElementById('kalkulator_jam').value;
    
    if (!jenis || !jam) {
        alert('Silakan pilih jenis kendaraan dan isi lama parkir');
        return;
    }
    
    // Fetch tarif dari database
    fetch(`../ajax/get_tarif.php?jenis=${jenis}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tarifPerJam = data.tarif.tarif_per_jam;
                const tarifPerHari = data.tarif.tarif_per_hari;
                
                let biaya = 0;
                
                // Jika lebih dari 24 jam, gunakan tarif per hari
                if (jam >= 24) {
                    const hari = Math.floor(jam / 24);
                    const sisaJam = jam % 24;
                    biaya = (hari * tarifPerHari) + (sisaJam * tarifPerJam);
                } else {
                    biaya = jam * tarifPerJam;
                }
                
                // Tampilkan hasil
                document.getElementById('hasil_jenis').textContent = jenis;
                document.getElementById('hasil_jam').textContent = jam;
                document.getElementById('hasil_biaya').textContent = 'Rp ' + biaya.toLocaleString('id-ID');
                document.getElementById('hasil_kalkulator').style.display = 'block';
            } else {
                alert('Data tarif tidak ditemukan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghitung biaya');
        });
}
</script>

<?php include '../includes/footer.php'; ?>