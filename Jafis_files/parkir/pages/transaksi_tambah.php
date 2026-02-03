<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navigation.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kendaraan_id = $_POST['kendaraan_id'] ?? null;
    $jenis_transaksi = $_POST['jenis_transaksi'];
    $jumlah = $_POST['jumlah'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    
    // Jika kendaraan_id tidak dipilih, buat transaksi umum
    if (empty($kendaraan_id)) {
        $kendaraan_id = 0; // 0 untuk transaksi umum
    }
    
    $query = "INSERT INTO transaksi (kendaraan_id, jenis_transaksi, jumlah, metode_pembayaran, status, keterangan) 
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("isdsss", $kendaraan_id, $jenis_transaksi, $jumlah, $metode_pembayaran, $status, $keterangan);
    
    if ($stmt->execute()) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Transaksi berhasil ditambahkan!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Gagal menambahkan transaksi.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}

// Get daftar kendaraan untuk dropdown
$query_kendaraan = "SELECT id, nomor_plat, jenis_kendaraan FROM kendaraan ORDER BY nomor_plat";
$result_kendaraan = $koneksi->query($query_kendaraan);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Tambah Transaksi Manual
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="kendaraan_id" class="form-label">Kendaraan (Opsional)</label>
                            <select class="form-select" id="kendaraan_id" name="kendaraan_id">
                                <option value="">-- Transaksi Umum --</option>
                                <?php
                                if ($result_kendaraan->num_rows > 0) {
                                    while ($kendaraan = $result_kendaraan->fetch_assoc()) {
                                        echo '<option value="' . $kendaraan['id'] . '">';
                                        echo htmlspecialchars($kendaraan['nomor_plat']) . ' - ' . htmlspecialchars($kendaraan['jenis_kendaraan']);
                                        echo '</option>';
                                    }
                                }
                                ?>
                            </select>
                            <div class="form-text">Kosongkan untuk transaksi umum (non-kendaraan)</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jenis_transaksi" class="form-label">Jenis Transaksi</label>
                            <select class="form-select" id="jenis_transaksi" name="jenis_transaksi" required>
                                <option value="Keluar">Keluar (Pendapatan Parkir)</option>
                                <option value="Masuk">Masuk (Pengeluaran)</option>
                                <option value="Topup">Topup (Isi Saldo)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="jumlah" 
                                       name="jumlah" min="1000" step="500" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="Cash" selected>Cash (Tunai)</option>
                                <option value="E-money">E-money (E-money/Dana/OVO)</option>
                                <option value="Transfer">Transfer (Bank/QRIS)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Sukses" selected>Sukses</option>
                                <option value="Pending">Pending</option>
                                <option value="Gagal">Gagal</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" 
                                      rows="3" placeholder="Contoh: Pembayaran parkir, Topup saldo, dll."></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Simpan Transaksi
                            </button>
                            <a href="transaksi_daftar.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-list"></i> Lihat Daftar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>