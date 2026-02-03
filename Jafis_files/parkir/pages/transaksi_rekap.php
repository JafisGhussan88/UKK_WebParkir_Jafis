<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navigation.php';

// Default waktu
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-d');
$tanggal_selesai = $_GET['tanggal_selesai'] ?? date('Y-m-d');
$jenis_rekap = $_GET['jenis_rekap'] ?? 'harian';

// Set default untuk jenis rekap tertentu
if ($jenis_rekap == 'harian' && $tanggal_mulai == $tanggal_selesai) {
    $tanggal_mulai = date('Y-m-d');
    $tanggal_selesai = date('Y-m-d');
} elseif ($jenis_rekap == 'bulanan') {
    $tanggal_mulai = date('Y-m-01');
    $tanggal_selesai = date('Y-m-t');
} elseif ($jenis_rekap == 'tahunan') {
    $tahun = date('Y');
    $tanggal_mulai = $tahun . '-01-01';
    $tanggal_selesai = $tahun . '-12-31';
}
?>

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-chart-line text-primary"></i> Rekap Transaksi
    </h1>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt"></i> Pilih Periode
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Jenis Rekap</label>
                    <select class="form-select" name="jenis_rekap" id="jenis_rekap" onchange="ubahJenisRekap(this.value)">
                        <option value="harian" <?php echo $jenis_rekap == 'harian' ? 'selected' : ''; ?>>Harian</option>
                        <option value="mingguan" <?php echo $jenis_rekap == 'mingguan' ? 'selected' : ''; ?>>Mingguan</option>
                        <option value="bulanan" <?php echo $jenis_rekap == 'bulanan' ? 'selected' : ''; ?>>Bulanan</option>
                        <option value="tahunan" <?php echo $jenis_rekap == 'tahunan' ? 'selected' : ''; ?>>Tahunan</option>
                        <option value="custom" <?php echo $jenis_rekap == 'custom' ? 'selected' : ''; ?>>Custom</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="tanggal_mulai" 
                           id="tanggal_mulai" value="<?php echo htmlspecialchars($tanggal_mulai); ?>">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="tanggal_selesai" 
                           id="tanggal_selesai" value="<?php echo htmlspecialchars($tanggal_selesai); ?>">
                </div>
                
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <!-- Tombol Cepat -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="btn-group" role="group">
                        <a href="?jenis_rekap=harian&tanggal_mulai=<?php echo date('Y-m-d'); ?>&tanggal_selesai=<?php echo date('Y-m-d'); ?>" 
                           class="btn btn-sm btn-outline-primary">Hari Ini</a>
                        <a href="?jenis_rekap=mingguan&tanggal_mulai=<?php echo date('Y-m-d', strtotime('-7 days')); ?>&tanggal_selesai=<?php echo date('Y-m-d'); ?>" 
                           class="btn btn-sm btn-outline-primary">7 Hari Terakhir</a>
                        <a href="?jenis_rekap=bulanan&tanggal_mulai=<?php echo date('Y-m-01'); ?>&tanggal_selesai=<?php echo date('Y-m-t'); ?>" 
                           class="btn btn-sm btn-outline-primary">Bulan Ini</a>
                        <a href="?jenis_rekap=tahunan&tanggal_mulai=<?php echo date('Y-01-01'); ?>&tanggal_selesai=<?php echo date('Y-12-31'); ?>" 
                           class="btn btn-sm btn-outline-primary">Tahun Ini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Ringkasan -->
    <?php
    // Query untuk ringkasan
    $query_summary = "SELECT 
                        COUNT(*) as total_transaksi,
                        SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as total_pendapatan,
                        SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as total_pengeluaran,
                        SUM(CASE WHEN jenis_transaksi = 'Topup' THEN jumlah ELSE 0 END) as total_topup,
                        SUM(jumlah) as total_keseluruhan,
                        AVG(jumlah) as rata_rata
                      FROM transaksi
                      WHERE DATE(created_at) BETWEEN ? AND ?";
    $stmt_summary = $koneksi->prepare($query_summary);
    $stmt_summary->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
    $stmt_summary->execute();
    $result_summary = $stmt_summary->get_result();
    $summary = $result_summary->fetch_assoc();
    ?>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Transaksi</h5>
                    <h2><?php echo $summary['total_transaksi'] ?? 0; ?></h2>
                    <p class="mb-0">Periode: <?php echo date('d/m/Y', strtotime($tanggal_mulai)); ?> - <?php echo date('d/m/Y', strtotime($tanggal_selesai)); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Pendapatan</h5>
                    <h2>Rp <?php echo number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Dari transaksi Keluar</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Pengeluaran</h5>
                    <h2>Rp <?php echo number_format($summary['total_pengeluaran'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Dari transaksi Masuk</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Rata-rata</h5>
                    <h2>Rp <?php echo number_format($summary['rata_rata'] ?? 0, 0, ',', '.'); ?></h2>
                    <p class="mb-0">Per transaksi</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Grafik Trend -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-chart-area"></i> Grafik Trend Transaksi
            </h5>
        </div>
        <div class="card-body">
            <canvas id="trendChart" height="100"></canvas>
        </div>
    </div>
    
    <!-- Rekap Per Jenis -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-th-list"></i> Rekap Per Jenis Transaksi
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total Nilai</th>
                            <th>Persentase</th>
                            <th>Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query per jenis
                        $query_jenis = "SELECT 
                                        jenis_transaksi,
                                        COUNT(*) as jumlah,
                                        SUM(jumlah) as total,
                                        AVG(jumlah) as rata
                                      FROM transaksi
                                      WHERE DATE(created_at) BETWEEN ? AND ?
                                      GROUP BY jenis_transaksi
                                      ORDER BY total DESC";
                        $stmt_jenis = $koneksi->prepare($query_jenis);
                        $stmt_jenis->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
                        $stmt_jenis->execute();
                        $result_jenis = $stmt_jenis->get_result();
                        
                        $total_all = $summary['total_keseluruhan'] ?? 1; // hindari pembagian 0
                        
                        if ($result_jenis->num_rows > 0) {
                            while ($row = $result_jenis->fetch_assoc()) {
                                $persentase = ($row['total'] / $total_all) * 100;
                                $jenis_color = '';
                                
                                if ($row['jenis_transaksi'] == 'Keluar') {
                                    $jenis_color = 'success';
                                } elseif ($row['jenis_transaksi'] == 'Masuk') {
                                    $jenis_color = 'warning';
                                } else {
                                    $jenis_color = 'info';
                                }
                                
                                echo "<tr>";
                                echo "<td><span class='badge bg-$jenis_color'>" . $row['jenis_transaksi'] . "</span></td>";
                                echo "<td>" . $row['jumlah'] . "</td>";
                                echo "<td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>";
                                echo "<td>
                                        <div class='progress' style='height: 20px;'>
                                            <div class='progress-bar bg-$jenis_color' style='width: " . round($persentase) . "%'>
                                                " . round($persentase, 1) . "%
                                            </div>
                                        </div>
                                      </td>";
                                echo "<td>Rp " . number_format($row['rata'], 0, ',', '.') . "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Rekap Harian (untuk periode lebih dari 1 hari) -->
    <?php if ($tanggal_mulai != $tanggal_selesai): ?>
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0">
                <i class="fas fa-calendar-day"></i> Rekap Harian
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-warning">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jumlah Transaksi</th>
                            <th>Pendapatan (Keluar)</th>
                            <th>Pengeluaran (Masuk)</th>
                            <th>Topup</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query rekap harian
                        $query_harian = "SELECT 
                                        DATE(created_at) as tanggal,
                                        COUNT(*) as jumlah,
                                        SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as pendapatan,
                                        SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as pengeluaran,
                                        SUM(CASE WHEN jenis_transaksi = 'Topup' THEN jumlah ELSE 0 END) as topup,
                                        SUM(jumlah) as total
                                      FROM transaksi
                                      WHERE DATE(created_at) BETWEEN ? AND ?
                                      GROUP BY DATE(created_at)
                                      ORDER BY tanggal DESC";
                        $stmt_harian = $koneksi->prepare($query_harian);
                        $stmt_harian->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
                        $stmt_harian->execute();
                        $result_harian = $stmt_harian->get_result();
                        
                        if ($result_harian->num_rows > 0) {
                            while ($row = $result_harian->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>";
                                echo "<td>" . $row['jumlah'] . "</td>";
                                echo "<td>Rp " . number_format($row['pendapatan'], 0, ',', '.') . "</td>";
                                echo "<td>Rp " . number_format($row['pengeluaran'], 0, ',', '.') . "</td>";
                                echo "<td>Rp " . number_format($row['topup'], 0, ',', '.') . "</td>";
                                echo "<td><strong>Rp " . number_format($row['total'], 0, ',', '.') . "</strong></td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Tombol Aksi -->
    <!-- <div class="mt-4 text-center">
        <button onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Rekap
        </button>
        <a href="transaksi_daftar.php?tanggal_mulai=<?php echo $tanggal_mulai; ?>&tanggal_selesai=<?php echo $tanggal_selesai; ?>" 
           class="btn btn-primary">
            <i class="fas fa-list"></i> Lihat Detail Transaksi
        </a>
    </div> -->


    <!-- Tombol Aksi -->
    <div class="mt-4 text-center">
        <button onclick="window.print()" class="btn btn-success">
            <i class="fas fa-print"></i> Cetak Rekap
        </button>
        <a href="transaksi_export.php?tanggal_mulai=<?php echo $tanggal_mulai; ?>&tanggal_selesai=<?php echo $tanggal_selesai; ?>" 
        class="btn btn-primary">
            <i class="fas fa-file-excel"></i> Export CSV
        </a>
        <a href="transaksi_daftar.php?tanggal_mulai=<?php echo $tanggal_mulai; ?>&tanggal_selesai=<?php echo $tanggal_selesai; ?>" 
        class="btn btn-info">
            <i class="fas fa-list"></i> Lihat Detail
        </a>
    </div>



</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Fungsi untuk ubah jenis rekap
function ubahJenisRekap(jenis) {
    const sekarang = new Date();
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    
    switch(jenis) {
        case 'harian':
            const hariIni = sekarang.toISOString().split('T')[0];
            tanggalMulai.value = hariIni;
            tanggalSelesai.value = hariIni;
            break;
            
        case 'mingguan':
            const mingguLalu = new Date(sekarang);
            mingguLalu.setDate(sekarang.getDate() - 7);
            tanggalMulai.value = mingguLalu.toISOString().split('T')[0];
            tanggalSelesai.value = sekarang.toISOString().split('T')[0];
            break;
            
        case 'bulanan':
            const bulanIni = sekarang.toISOString().split('T')[0].substring(0, 7);
            tanggalMulai.value = bulanIni + '-01';
            
            const lastDay = new Date(sekarang.getFullYear(), sekarang.getMonth() + 1, 0);
            tanggalSelesai.value = lastDay.toISOString().split('T')[0];
            break;
            
        case 'tahunan':
            const tahunIni = sekarang.getFullYear();
            tanggalMulai.value = tahunIni + '-01-01';
            tanggalSelesai.value = tahunIni + '-12-31';
            break;
            
        case 'custom':
            // Biarkan user input manual
            break;
    }
}

// Data untuk grafik trend
<?php
// Ambil data untuk grafik (7 hari terakhir)
$query_chart = "SELECT 
                    DATE(created_at) as tanggal,
                    SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as pendapatan,
                    SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as pengeluaran,
                    SUM(jumlah) as total
                FROM transaksi
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY DATE(created_at)
                ORDER BY tanggal";
$stmt_chart = $koneksi->prepare($query_chart);
$stmt_chart->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt_chart->execute();
$result_chart = $stmt_chart->get_result();

$labels = [];
$pendapatanData = [];
$pengeluaranData = [];
$totalData = [];

while ($row = $result_chart->fetch_assoc()) {
    $labels[] = date('d/m', strtotime($row['tanggal']));
    $pendapatanData[] = $row['pendapatan'];
    $pengeluaranData[] = $row['pengeluaran'];
    $totalData[] = $row['total'];
}
?>

// Buat grafik
const ctx = document.getElementById('trendChart').getContext('2d');
const trendChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [
            {
                label: 'Pendapatan',
                data: <?php echo json_encode($pendapatanData); ?>,
                borderColor: 'rgb(40, 167, 69)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Pengeluaran',
                data: <?php echo json_encode($pengeluaranData); ?>,
                borderColor: 'rgb(255, 193, 7)',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Total',
                data: <?php echo json_encode($totalData); ?>,
                borderColor: 'rgb(23, 162, 184)',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                fill: true,
                tension: 0.4,
                borderDash: [5, 5]
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Trend Transaksi per Hari'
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
    .btn-group,
    .text-center,
    #jenis_rekap,
    .form-control,
    form {
        display: none !important;
    }
    
    .card {
        break-inside: avoid;
        margin-bottom: 20px;
    }
    
    h1, h2, h3, h4, h5 {
        color: #000 !important;
    }
}

.progress {
    margin-bottom: 0;
}
</style>

<?php include '../includes/footer.php'; ?>