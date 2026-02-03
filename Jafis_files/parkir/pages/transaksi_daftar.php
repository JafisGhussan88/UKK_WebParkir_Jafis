<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navigation.php';

// Filter tanggal
$filter_tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$filter_jenis = $_GET['jenis'] ?? '';

// Query dengan filter
$query = "SELECT t.*, k.nomor_plat, k.jenis_kendaraan 
          FROM transaksi t
          JOIN kendaraan k ON t.kendaraan_id = k.id
          WHERE DATE(t.created_at) = ?
          " . ($filter_jenis ? "AND t.jenis_transaksi = ?" : "") . "
          ORDER BY t.created_at DESC";
          
$stmt = $koneksi->prepare($query);
if ($filter_jenis) {
    $stmt->bind_param("ss", $filter_tanggal, $filter_jenis);
} else {
    $stmt->bind_param("s", $filter_tanggal);
}
$stmt->execute();
$result = $stmt->get_result();

// Hitung total
$query_total = "SELECT 
                SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as total_keluar,
                SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as total_masuk,
                SUM(CASE WHEN jenis_transaksi = 'Topup' THEN jumlah ELSE 0 END) as total_topup
                FROM transaksi
                WHERE DATE(created_at) = ?";
$stmt_total = $koneksi->prepare($query_total);
$stmt_total->bind_param("s", $filter_tanggal);
$stmt_total->execute();
$total_result = $stmt_total->get_result();
$totals = $total_result->fetch_assoc();
?>

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-exchange-alt text-primary"></i> Transaksi Parkir
    </h1>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="fas fa-filter"></i> Filter Transaksi
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" 
                           value="<?php echo htmlspecialchars($filter_tanggal); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Transaksi</label>
                    <select class="form-select" name="jenis">
                        <option value="">Semua</option>
                        <option value="Masuk" <?php echo $filter_jenis == 'Masuk' ? 'selected' : ''; ?>>Masuk</option>
                        <option value="Keluar" <?php echo $filter_jenis == 'Keluar' ? 'selected' : ''; ?>>Keluar</option>
                        <option value="Topup" <?php echo $filter_jenis == 'Topup' ? 'selected' : ''; ?>>Topup</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Ringkasan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan Keluar</h5>
                    <h2>Rp <?php echo number_format($totals['total_keluar'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Transaksi: Keluar</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Transaksi Masuk</h5>
                    <h2>Rp <?php echo number_format($totals['total_masuk'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Transaksi: Masuk</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Topup</h5>
                    <h2>Rp <?php echo number_format($totals['total_topup'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Transaksi: Topup</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Daftar Transaksi -->
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-list"></i> Daftar Transaksi
                <small class="ms-2"><?php echo date('d/m/Y', strtotime($filter_tanggal)); ?></small>
            </h4>
            <div>
                <a href="transaksi_tambah.php" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Tambah Manual
                </a>
                <button onclick="window.print()" class="btn btn-light btn-sm ms-2">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>No. Plat</th>
                            <th>Jenis Kendaraan</th>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total_hari = 0;
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $total_hari += $row['jumlah'];
                                
                                // Warna jenis transaksi
                                $jenis_badge = '';
                                if ($row['jenis_transaksi'] == 'Keluar') {
                                    $jenis_badge = 'success';
                                } elseif ($row['jenis_transaksi'] == 'Masuk') {
                                    $jenis_badge = 'info';
                                } else {
                                    $jenis_badge = 'warning';
                                }
                                
                                // Warna status
                                $status_badge = '';
                                if ($row['status'] == 'Sukses') {
                                    $status_badge = 'success';
                                } elseif ($row['status'] == 'Pending') {
                                    $status_badge = 'warning';
                                } else {
                                    $status_badge = 'danger';
                                }
                                
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . date('H:i:s', strtotime($row['created_at'])) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nomor_plat']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['jenis_kendaraan']) . "</td>";
                                echo "<td><span class='badge bg-$jenis_badge'>" . $row['jenis_transaksi'] . "</span></td>";
                                echo "<td>Rp " . number_format($row['jumlah'], 0, ',', '.') . "</td>";
                                echo "<td>" . $row['metode_pembayaran'] . "</td>";
                                echo "<td><span class='badge bg-$status_badge'>" . $row['status'] . "</span></td>";
                                echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9' class='text-center'>Tidak ada transaksi hari ini</td></tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total Hari Ini:</strong></td>
                            <td><strong>Rp <?php echo number_format($total_hari, 0, ',', '.'); ?></strong></td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-3 text-center text-muted">
                <small>
                    <i class="fas fa-info-circle"></i> 
                    Transaksi otomatis tercatat saat kendaraan keluar. 
                    Total: <?php echo ($no - 1); ?> transaksi
                </small>
            </div>
        </div>
    </div>
    
    <!-- Grafik Sederhana -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-chart-bar"></i> Ringkasan Harian
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <canvas id="transaksiChart" width="400" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Transaksi Sukses:</span>
                            <span class="badge bg-success"><?php echo $result->num_rows; ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Rata-rata per Transaksi:</span>
                            <span>Rp <?php echo $result->num_rows > 0 ? number_format($total_hari / $result->num_rows, 0, ',', '.') : 0; ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Transaksi Terbesar:</span>
                            <span>Rp <?php echo number_format($total_hari, 0, ',', '.'); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Waktu Transaksi:</span>
                            <span><?php echo date('H:i', strtotime($filter_tanggal)); ?> - Sekarang</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk chart
const ctx = document.getElementById('transaksiChart').getContext('2d');
const transaksiChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Keluar', 'Masuk', 'Topup'],
        datasets: [{
            label: 'Jumlah Transaksi',
            data: [
                <?php echo $totals['total_keluar'] ?? 0; ?>,
                <?php echo $totals['total_masuk'] ?? 0; ?>,
                <?php echo $totals['total_topup'] ?? 0; ?>
            ],
            backgroundColor: [
                'rgba(40, 167, 69, 0.8)',
                'rgba(23, 162, 184, 0.8)',
                'rgba(255, 193, 7, 0.8)'
            ],
            borderColor: [
                'rgb(40, 167, 69)',
                'rgb(23, 162, 184)',
                'rgb(255, 193, 7)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            },
            title: {
                display: true,
                text: 'Total Transaksi per Jenis'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>

<style>
@media print {
    .card-header .btn,
    .card:not(.mb-4),
    .list-group,
    canvas {
        display: none !important;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>