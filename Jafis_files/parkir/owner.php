<?php
require_once 'config/database.php';
include 'includes/header.php';
// include 'includes/navigation.php';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="owner.php">
            <i class="fa-solid fa-user"></i> Ir. Ghussan Jafis
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="owner.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="parkirDropdown" role="button" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-car"></i> Kendaraan
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../parkir/pages/tambah.php">Tambah Kendaraan</a></li>
                        <li><a class="dropdown-item" href="../parkir/owner.php">Daftar Kendaraan</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="areaDropdown" role="button" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-map-marker-alt"></i> Area Parkir
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../parkir/pages/area_tambah.php">Tambah Area</a></li>
                        <li><a class="dropdown-item" href="../parkir/pages/area_daftar.php">Daftar Area</a></li>
                        <li><a class="dropdown-item" href="../parkir/pages/slot_daftar.php">Kelola Slot</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../parkir/pages/tarif_daftar.php">
                        <i class="fas fa-money-bill-wave"></i> Tarif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.html">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h1 class="my-4 text-center">
        <i class="fas fa-parking text-primary"></i> Parkir
    </h1>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Kendaraan</h5>
                    <?php
                    $query = "SELECT COUNT(*) as total FROM kendaraan";
                    $result = $koneksi->query($query);
                    $row = $result->fetch_assoc();
                    echo "<h2>" . $row['total'] . "</h2>";
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Sedang Parkir</h5>
                    <?php
                    $query = "SELECT COUNT(*) as total FROM kendaraan WHERE status = 'Masuk'";
                    $result = $koneksi->query($query);
                    $row = $result->fetch_assoc();
                    echo "<h2>" . $row['total'] . "</h2>";
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Mobil</h5>
                    <?php
                    $query = "SELECT COUNT(*) as total FROM kendaraan WHERE jenis_kendaraan = 'Mobil' AND status = 'Masuk'";
                    $result = $koneksi->query($query);
                    $row = $result->fetch_assoc();
                    echo "<h2>" . $row['total'] . "</h2>";
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Motor</h5>
                    <?php
                    $query = "SELECT COUNT(*) as total FROM kendaraan WHERE jenis_kendaraan = 'Motor' AND status = 'Masuk'";
                    $result = $koneksi->query($query);
                    $row = $result->fetch_assoc();
                    echo "<h2>" . $row['total'] . "</h2>";
                    ?>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Transaksi Hari Ini</h5>
                    <?php
                    $query = "SELECT COUNT(*) as total FROM transaksi WHERE DATE(created_at) = CURDATE()";
                    $result = $koneksi->query($query);
                    $row = $result->fetch_assoc();
                    echo "<h2>" . $row['total'] . "</h2>";
                    ?>
                    <a href="pages/transaksi_laporan.php" class="text-white btn ">
                        <small><i class="fas fa-file-alt"></i> Lihat Laporan</small>
                    </a>
                </div>
            </div>
        </div>

    </div>

        

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-list"></i> Daftar Kendaraan Parkir
            </h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nomor Plat</th>
                            <th>Jenis Kendaraan</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM kendaraan ORDER BY tanggal_masuk DESC";
                        $result = $koneksi->query($query);
                        $no = 1;
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_color = $row['status'] == 'Masuk' ? 'success' : 'secondary';
                                $biaya = $row['biaya'] ? 'Rp ' . number_format($row['biaya'], 0, ',', '.') : '-';
                                $tanggal_keluar = $row['tanggal_keluar'] ? date('d/m/Y H:i', strtotime($row['tanggal_keluar'])) : '-';
                                
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nomor_plat']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['jenis_kendaraan']) . "</td>";
                                echo "<td>" . date('d/m/Y H:i', strtotime($row['tanggal_masuk'])) . "</td>";
                                echo "<td>" . $tanggal_keluar . "</td>";
                                echo "<td><span class='badge bg-$status_color'>" . htmlspecialchars($row['status']) . "</span></td>";
                                echo "<td>" . $biaya . "</td>";
                                echo "<td>";
                                echo "<a href='pages/edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning'><i class='fas fa-edit'></i></a> ";
                                echo "<button onclick='confirmDelete(" . $row['id'] . ")' class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></button>";
                                
                                if ($row['status'] == 'Masuk') {
                                    echo " <a href='pages/proses.php?action=keluar&id=" . $row['id'] . "' class='btn btn-sm btn-success'><i class='fas fa-sign-out-alt'></i> Keluar</a>";
                                }

                                // Tombol Cetak Struk
                                echo " <a href='pages/cetak_struk.php?id=" . $row['id'] . "' target='_blank' class='btn btn-sm btn-info'>
                                        <i class='fas fa-print'></i> Cetak
                                    </a>";

                                echo "</td>";
                                echo "</tr>";

                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>Tidak ada data kendaraan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <a href="pages/tambah.php" class="btn btn-primary mt-3">
                <i class="fas fa-plus"></i> Tambah Kendaraan Baru
            </a>
        </div>
    </div>

    <!-- Info Slot Parkir -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-th-large"></i> Status Slot Parkir per Area
                    </h4>
                </div>
                <div class="card-body">
                    <?php
                    $query = "SELECT a.*, 
                             COUNT(s.id) as total_slot,
                             SUM(CASE WHEN s.status = 'Terisi' THEN 1 ELSE 0 END) as terisi,
                             SUM(CASE WHEN s.status = 'Perbaikan' THEN 1 ELSE 0 END) as perbaikan
                             FROM area_parkir a
                             LEFT JOIN slot_parkir s ON a.id = s.area_id
                             GROUP BY a.id
                             ORDER BY a.nama_area";
                    $result = $koneksi->query($query);
                    
                    if ($result->num_rows > 0) {
                        while ($area = $result->fetch_assoc()) {
                            $tersedia = $area['total_slot'] - $area['terisi'] - $area['perbaikan'];
                            $persentase_terisi = $area['total_slot'] > 0 ? 
                                ($area['terisi'] / $area['total_slot']) * 100 : 0;
                            
                            if ($persentase_terisi >= 90) {
                                $progress_class = 'bg-danger';
                            } elseif ($persentase_terisi >= 70) {
                                $progress_class = 'bg-warning';
                            } else {
                                $progress_class = 'bg-success';
                            }
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>
                                        <strong><?php echo htmlspecialchars($area['nama_area']); ?></strong>
                                        <span class="badge bg-secondary"><?php echo $area['jenis_kendaraan']; ?></span>
                                    </span>
                                    <span>
                                        <span class="text-success">
                                            <i class="fas fa-square"></i> <?php echo $tersedia; ?> Tersedia
                                        </span>
                                        <span class="text-danger mx-2">
                                            <i class="fas fa-car"></i> <?php echo $area['terisi']; ?> Terisi
                                        </span>
                                        <span class="text-warning">
                                            <i class="fas fa-tools"></i> <?php echo $area['perbaikan']; ?> Perbaikan
                                        </span>
                                    </span>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: <?php echo ($tersedia / $area['total_slot']) * 100; ?>%">
                                        Tersedia
                                    </div>
                                    <div class="progress-bar bg-danger" role="progressbar" 
                                         style="width: <?php echo ($area['terisi'] / $area['total_slot']) * 100; ?>%">
                                        Terisi
                                    </div>
                                    <div class="progress-bar bg-warning" role="progressbar" 
                                         style="width: <?php echo ($area['perbaikan'] / $area['total_slot']) * 100; ?>%">
                                        Perbaikan
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p class="text-center">Belum ada area parkir</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>


    <!-- Info Tarif -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0">
                    <i class="fas fa-money-bill-wave"></i> Tarif Parkir Saat Ini
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $query = "SELECT * FROM tarif_parkir WHERE status = 'Aktif' ORDER BY jenis_kendaraan";
                    $result = $koneksi->query($query);
                    
                    if ($result->num_rows > 0) {
                        while ($tarif = $result->fetch_assoc()) {
                            ?>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <?php if ($tarif['jenis_kendaraan'] == 'Mobil'): ?>
                                                <i class="fas fa-car text-primary"></i> Mobil
                                            <?php else: ?>
                                                <i class="fas fa-motorcycle text-info"></i> Motor
                                            <?php endif; ?>
                                        </h5>
                                        <p class="mb-1">
                                            <i class="fas fa-clock"></i> Per Jam: 
                                            <strong>Rp <?php echo number_format($tarif['tarif_per_jam'], 0, ',', '.'); ?></strong>
                                        </p>
                                        <?php if ($tarif['tarif_per_hari']): ?>
                                        <p class="mb-0">
                                            <i class="fas fa-calendar-day"></i> Per Hari (24 jam): 
                                            <strong>Rp <?php echo number_format($tarif['tarif_per_hari'], 0, ',', '.'); ?></strong>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12 text-center">
                                <p class="text-muted">Belum ada tarif yang diatur</p>
                                <a href="pages/tarif_daftar.php" class="btn btn-warning btn-sm">
                                    <i class="fas fa-cog"></i> Atur Tarif
                                </a>
                              </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Transaksi Terbaru -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-history"></i> Transaksi Terbaru Hari Ini
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>No. Plat</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT t.*, k.nomor_plat, k.jenis_kendaraan 
                                      FROM transaksi t
                                      LEFT JOIN kendaraan k ON t.kendaraan_id = k.id
                                      WHERE DATE(t.created_at) = CURDATE()
                                      ORDER BY t.created_at DESC 
                                      LIMIT 5";
                            $result = $koneksi->query($query);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $status_badge = $row['status'] == 'Sukses' ? 'success' : 
                                                  ($row['status'] == 'Pending' ? 'warning' : 'danger');
                                    
                                    echo "<tr>";
                                    echo "<td>" . date('H:i', strtotime($row['created_at'])) . "</td>";
                                    echo "<td>" . ($row['nomor_plat'] ? htmlspecialchars($row['nomor_plat']) : '-') . "</td>";
                                    echo "<td><span class='badge bg-info'>" . $row['jenis_transaksi'] . "</span></td>";
                                    echo "<td>Rp " . number_format($row['jumlah'], 0, ',', '.') . "</td>";
                                    echo "<td><span class='badge bg-$status_badge'>" . $row['status'] . "</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>Belum ada transaksi hari ini</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="pages/transaksi_daftar.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-list"></i> Lihat Semua Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Link Cepat -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                <div class="btn-group" role="group">
                    <a href="pages/transaksi_rekap.php?jenis_rekap=harian&tanggal_mulai=<?php echo date('Y-m-d'); ?>&tanggal_selesai=<?php echo date('Y-m-d'); ?>" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-calendar-day"></i> Rekap Hari Ini
                    </a>
                    <a href="pages/transaksi_rekap.php?jenis_rekap=mingguan&tanggal_mulai=<?php echo date('Y-m-d', strtotime('-7 days')); ?>&tanggal_selesai=<?php echo date('Y-m-d'); ?>" 
                       class="btn btn-outline-success">
                        <i class="fas fa-calendar-week"></i> 7 Hari Terakhir
                    </a>
                    <a href="pages/transaksi_rekap.php?jenis_rekap=bulanan&tanggal_mulai=<?php echo date('Y-m-01'); ?>&tanggal_selesai=<?php echo date('Y-m-t'); ?>" 
                       class="btn btn-outline-warning">
                        <i class="fas fa-calendar-alt"></i> Bulan Ini
                    </a>
                    <a href="pages/transaksi_rekap.php?jenis_rekap=tahunan&tanggal_mulai=<?php echo date('Y-01-01'); ?>&tanggal_selesai=<?php echo date('Y-12-31'); ?>" 
                       class="btn btn-outline-danger">
                        <i class="fas fa-calendar"></i> Tahun Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


</div>

<?php include 'includes/footer.php'; ?>