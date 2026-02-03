<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navigation.php';

// Default tanggal
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
?>

<div class="container">
    <h1 class="my-4">
        <i class="fas fa-file-invoice text-success"></i> Laporan Harian
    </h1>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Pilih Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" 
                           value="<?php echo htmlspecialchars($tanggal); ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Ringkasan Laporan -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                <i class="fas fa-chart-pie"></i> Laporan Tanggal: <?php echo date('d/m/Y', strtotime($tanggal)); ?>
            </h4>
        </div>
        <div class="card-body">
            <?php
            // Query untuk laporan
            $query = "SELECT 
                        COUNT(*) as total_transaksi,
                        SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as total_keluar,
                        SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as total_masuk,
                        SUM(CASE WHEN jenis_transaksi = 'Topup' THEN jumlah ELSE 0 END) as total_topup,
                        SUM(jumlah) as total_keseluruhan,
                        COUNT(DISTINCT kendaraan_id) as total_kendaraan
                      FROM transaksi
                      WHERE DATE(created_at) = ?";
            $stmt = $koneksi->prepare($query);
            $stmt->bind_param("s", $tanggal);
            $stmt->execute();
            $result = $stmt->get_result();
            $laporan = $result->fetch_assoc();
            ?>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Transaksi</h5>
                            <h2><?php echo $laporan['total_transaksi'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pendapatan</h5>
                            <h2>Rp <?php echo number_format($laporan['total_keluar'] ?? 0, 0, ',', '.'); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pengeluaran</h5>
                            <h2>Rp <?php echo number_format($laporan['total_masuk'] ?? 0, 0, ',', '.'); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total</h5>
                            <h2>Rp <?php echo number_format($laporan['total_keseluruhan'] ?? 0, 0, ',', '.'); ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Cetak -->
            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn btn-success">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
                <a href="transaksi_daftar.php?tanggal=<?php echo $tanggal; ?>" class="btn btn-primary">
                    <i class="fas fa-list"></i> Lihat Detail Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .card-header .btn,
    .text-center {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
    }
}
</style>

<?php include '../includes/footer.php'; ?>