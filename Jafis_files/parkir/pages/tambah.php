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
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-car"></i> Tambah Data Kendaraan
                    </h4>
                </div>
                <div class="card-body">
                    <form action="proses.php" method="POST">
                        <input type="hidden" name="action" value="tambah">
                        
                        <div class="mb-3">
                            <label for="nomor_plat" class="form-label">Nomor Plat</label>
                            <input type="text" class="form-control" id="nomor_plat" name="nomor_plat" 
                                   placeholder="Contoh: B 1234 ABC" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                            <select class="form-select" id="jenis_kendaraan" name="jenis_kendaraan" required 
                                    onchange="loadAvailableSlots()">
                                <option value="">Pilih Jenis</option>
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="slot_id" class="form-label">Pilih Slot Parkir</label>
                            <select class="form-select" id="slot_id" name="slot_id" required>
                                <option value="">Pilih Slot Parkir</option>
                                <!-- Slot akan diisi oleh JavaScript -->
                            </select>
                            <div class="form-text" id="slot-info"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="datetime-local" class="form-control" id="tanggal_masuk" 
                                   name="tanggal_masuk" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Simpan Data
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

<script>
function loadAvailableSlots() {
    const jenis = document.getElementById('jenis_kendaraan').value;
    const slotSelect = document.getElementById('slot_id');
    const slotInfo = document.getElementById('slot-info');
    
    if (!jenis) {
        slotSelect.innerHTML = '<option value="">Pilih Jenis Kendaraan terlebih dahulu</option>';
        slotInfo.textContent = '';
        return;
    }
    
    // Clear existing options
    slotSelect.innerHTML = '<option value="">Memuat slot tersedia...</option>';
    
    // Fetch available slots via AJAX
    fetch(`../ajax/get_slots.php?jenis=${jenis}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                slotSelect.innerHTML = '<option value="">Pilih Slot Parkir</option>';
                
                if (data.slots.length > 0) {
                    data.slots.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.id;
                        option.textContent = `${slot.nomor_slot} (${slot.area_nama})`;
                        slotSelect.appendChild(option);
                    });
                    slotInfo.textContent = `Tersedia ${data.slots.length} slot untuk ${jenis}`;
                    slotInfo.className = 'form-text text-success';
                } else {
                    slotSelect.innerHTML = '<option value="">Tidak ada slot tersedia</option>';
                    slotInfo.textContent = `Tidak ada slot tersedia untuk ${jenis}. Coba pilih jenis lain.`;
                    slotInfo.className = 'form-text text-danger';
                }
            } else {
                slotSelect.innerHTML = '<option value="">Error memuat data</option>';
                slotInfo.textContent = 'Terjadi kesalahan saat memuat data slot.';
                slotInfo.className = 'form-text text-danger';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            slotSelect.innerHTML = '<option value="">Error memuat data</option>';
            slotInfo.textContent = 'Terjadi kesalahan saat memuat data slot.';
            slotInfo.className = 'form-text text-danger';
        });
}

// Load slots on page load if jenis is already selected
document.addEventListener('DOMContentLoaded', function() {
    const jenis = document.getElementById('jenis_kendaraan').value;
    if (jenis) {
        loadAvailableSlots();
    }
});
</script>

<?php include '../includes/footer.php'; ?>