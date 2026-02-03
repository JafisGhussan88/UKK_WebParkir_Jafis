<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$jenis = $_GET['jenis'] ?? '';

if (!$jenis) {
    echo json_encode(['success' => false, 'message' => 'Jenis kendaraan tidak ditemukan']);
    exit;
}

// Cari area yang cocok dengan jenis kendaraan
if ($jenis == 'Mobil') {
    $area_condition = "(jenis_kendaraan = 'Mobil' OR jenis_kendaraan = 'Semua')";
} else {
    $area_condition = "(jenis_kendaraan = 'Motor' OR jenis_kendaraan = 'Semua')";
}

// Query untuk mendapatkan slot tersedia
$query = "SELECT s.id, s.nomor_slot, a.nama_area as area_nama
          FROM slot_parkir s
          JOIN area_parkir a ON s.area_id = a.id
          WHERE s.status = 'Tersedia' 
          AND a.status = 'Aktif'
          AND $area_condition
          ORDER BY a.nama_area, s.nomor_slot";

$result = $koneksi->query($query);

$slots = [];
while ($row = $result->fetch_assoc()) {
    $slots[] = $row;
}

echo json_encode([
    'success' => true,
    'slots' => $slots
]);
?>