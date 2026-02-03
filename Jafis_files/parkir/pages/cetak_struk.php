<?php
require_once '../config/database.php';

// Pastikan ada ID kendaraan
if (!isset($_GET['id'])) {
    die('ID kendaraan tidak ditemukan');
}

$id = $_GET['id'];

// Ambil data kendaraan beserta slot dan area
$query = "SELECT 
            k.*,
            s.nomor_slot,
            a.nama_area,
            a.jenis_kendaraan as area_jenis
          FROM kendaraan k
          LEFT JOIN slot_parkir s ON k.slot_id = s.id
          LEFT JOIN area_parkir a ON s.area_id = a.id
          WHERE k.id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kendaraan = $result->fetch_assoc();

if (!$kendaraan) {
    die('Data kendaraan tidak ditemukan');
}

// Hitung lama parkir jika belum ada biaya
if (!$kendaraan['biaya'] && $kendaraan['status'] == 'Masuk') {
    // Hitung lama parkir dalam jam
    $tanggal_masuk = new DateTime($kendaraan['tanggal_masuk']);
    $sekarang = new DateTime();
    $selisih = $sekarang->diff($tanggal_masuk);
    $lama_jam = ($selisih->days * 24) + $selisih->h;
    if ($selisih->i > 0) $lama_jam++; // Bulatkan ke atas
    
    // Ambil tarif
    $query_tarif = "SELECT * FROM tarif_parkir 
                    WHERE jenis_kendaraan = ? AND status = 'Aktif' 
                    LIMIT 1";
    $stmt_tarif = $koneksi->prepare($query_tarif);
    $stmt_tarif->bind_param("s", $kendaraan['jenis_kendaraan']);
    $stmt_tarif->execute();
    $result_tarif = $stmt_tarif->get_result();
    $tarif = $result_tarif->fetch_assoc();
    
    // Hitung biaya
    $biaya = 0;
    if ($tarif) {
        if ($lama_jam >= 24) {
            $hari = floor($lama_jam / 24);
            $sisa_jam = $lama_jam % 24;
            $biaya = ($hari * $tarif['tarif_per_hari']) + ($sisa_jam * $tarif['tarif_per_jam']);
        } else {
            $biaya = $lama_jam * $tarif['tarif_per_jam'];
        }
        
        // Minimum 1 jam
        if ($biaya < $tarif['tarif_per_jam']) {
            $biaya = $tarif['tarif_per_jam'];
        }
    }
    
    $kendaraan['lama_jam'] = $lama_jam;
    $kendaraan['biaya'] = $biaya;
} elseif ($kendaraan['status'] == 'Keluar') {
    // Hitung lama parkir dari masuk sampai keluar
    $tanggal_masuk = new DateTime($kendaraan['tanggal_masuk']);
    $tanggal_keluar = new DateTime($kendaraan['tanggal_keluar']);
    $selisih = $tanggal_keluar->diff($tanggal_masuk);
    $lama_jam = ($selisih->days * 24) + $selisih->h;
    if ($selisih->i > 0) $lama_jam++; // Bulatkan ke atas
    $kendaraan['lama_jam'] = $lama_jam;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk Parkir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }
        
        body {
            background: #fff;
            padding: 10px;
        }
        
        .struk {
            width: 280px;
            margin: 0 auto;
            border: 1px dashed #333;
            padding: 15px;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 12px;
            color: #666;
        }
        
        .data-kendaraan {
            margin-bottom: 15px;
        }
        
        .data-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px dotted #ddd;
        }
        
        .label {
            font-weight: bold;
        }
        
        .value {
            text-align: right;
        }
        
        .biaya {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #333;
        }
        
        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
            padding: 10px;
            background: #f0f0f0;
            border: 1px solid #333;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px dashed #333;
            padding-top: 10px;
        }
        
        .garis {
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        
        .barcode {
            text-align: center;
            margin: 15px 0;
            font-family: 'Libre Barcode 128', cursive;
            font-size: 30px;
        }
        
        .terimakasih {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
            font-size: 14px;
        }
        
        /* Tombol cetak */
        @media screen {
            .print-only {
                display: none;
            }
            
            .no-print {
                text-align: center;
                margin: 20px;
            }
            
            button {
                padding: 10px 20px;
                background: #4CAF50;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
            }
            
            button:hover {
                background: #45a049;
            }
        }
        
        @media print {
            .no-print {
                display: none;
            }
            
            body {
                padding: 0;
            }
            
            .struk {
                border: none;
                padding: 0;
            }
        }
    </style>
    
    <!-- Font untuk barcode -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
</head>
<body>
    <div class="struk">
        <!-- Header -->
        <div class="header">
            <h1>PARKIR MALL</h1>
            <p>Jl. Parkir No. 123, Kota</p>
            <p>Telp: (021) 123-4567</p>
        </div>
        
        <!-- Barcode -->
        <div class="barcode">
            *<?php echo str_pad($kendaraan['id'], 8, '0', STR_PAD_LEFT); ?>*
        </div>
        
        <!-- Data Kendaraan -->
        <div class="data-kendaraan">
            <div class="data-item">
                <span class="label">No. Plat:</span>
                <span class="value"><?php echo htmlspecialchars($kendaraan['nomor_plat']); ?></span>
            </div>
            
            <div class="data-item">
                <span class="label">Jenis:</span>
                <span class="value"><?php echo htmlspecialchars($kendaraan['jenis_kendaraan']); ?></span>
            </div>
            
            <div class="data-item">
                <span class="label">Area/Slot:</span>
                <span class="value">
                    <?php 
                    echo $kendaraan['nama_area'] ? htmlspecialchars($kendaraan['nama_area']) : '-';
                    echo ' / ';
                    echo $kendaraan['nomor_slot'] ? htmlspecialchars($kendaraan['nomor_slot']) : '-';
                    ?>
                </span>
            </div>
            
            <div class="garis"></div>
            
            <div class="data-item">
                <span class="label">Masuk:</span>
                <span class="value"><?php echo date('d/m/Y H:i', strtotime($kendaraan['tanggal_masuk'])); ?></span>
            </div>
            
            <?php if ($kendaraan['status'] == 'Keluar' && $kendaraan['tanggal_keluar']): ?>
            <div class="data-item">
                <span class="label">Keluar:</span>
                <span class="value"><?php echo date('d/m/Y H:i', strtotime($kendaraan['tanggal_keluar'])); ?></span>
            </div>
            <?php endif; ?>
            
            <div class="data-item">
                <span class="label">Lama Parkir:</span>
                <span class="value">
                    <?php 
                    echo isset($kendaraan['lama_jam']) ? $kendaraan['lama_jam'] . ' jam' : '-';
                    ?>
                </span>
            </div>
            
            <div class="data-item">
                <span class="label">Status:</span>
                <span class="value">
                    <?php 
                    $status_color = $kendaraan['status'] == 'Masuk' ? 'green' : 'red';
                    echo '<span style="color: ' . $status_color . ';">' . $kendaraan['status'] . '</span>';
                    ?>
                </span>
            </div>
        </div>
        
        <!-- Biaya -->
        <div class="biaya">
            <div class="data-item">
                <span class="label">Biaya Parkir:</span>
                <span class="value">
                    <?php 
                    if ($kendaraan['biaya']) {
                        echo 'Rp ' . number_format($kendaraan['biaya'], 0, ',', '.');
                    } else {
                        echo '-';
                    }
                    ?>
                </span>
            </div>
            
            <?php if ($kendaraan['status'] == 'Masuk'): ?>
            <div class="data-item">
                <span class="label">Estimasi:</span>
                <span class="value" style="color: #666;">
                    <?php 
                    if (isset($kendaraan['lama_jam']) && $kendaraan['lama_jam'] > 0) {
                        echo 'Rp ' . number_format($kendaraan['biaya'], 0, ',', '.');
                    } else {
                        echo 'Belum keluar';
                    }
                    ?>
                </span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Total -->
        <?php if ($kendaraan['biaya']): ?>
        <div class="total">
            TOTAL: Rp <?php echo number_format($kendaraan['biaya'], 0, ',', '.'); ?>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="footer">
            <p>================================</p>
            <p>Simpan struk ini sebagai bukti pembayaran</p>
            <p>Terima kasih atas kunjungan Anda</p>
            <p>Struk dicetak: <?php echo date('d/m/Y H:i:s'); ?></p>
            <p>ID Transaksi: <?php echo str_pad($kendaraan['id'], 8, '0', STR_PAD_LEFT); ?></p>
        </div>
        
        <!-- Pesan terima kasih -->
        <div class="terimakasih">
            SELAMAT JALAN!
        </div>
    </div>
    
    <!-- Tombol untuk cetak -->
    <div class="no-print">
        <button onclick="window.print()">
            <i class="fas fa-print"></i> CETAK STRUK
        </button>
        <button onclick="window.close()" style="background: #666; margin-left: 10px;">
            <i class="fas fa-times"></i> TUTUP
        </button>
        
        <div style="margin-top: 20px; color: #666; font-size: 14px;">
            <p><strong>Catatan:</strong> Struk ini hanya simulasi untuk keperluan demo.</p>
            <p>Pastikan printer thermal sudah terhubung sebelum mencetak.</p>
        </div>
    </div>
    
    <script>
        // Auto print jika diakses dengan parameter print=true
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('print') && urlParams.get('print') === 'true') {
            window.print();
        }
        
        // Fokus ke tombol cetak
        window.onload = function() {
            const buttons = document.querySelectorAll('button');
            if (buttons.length > 0) {
                buttons[0].focus();
            }
        };
    </script>
</body>
</html>