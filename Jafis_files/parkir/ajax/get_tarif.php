<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$jenis = $_GET['jenis'] ?? '';

if (!$jenis) {
    echo json_encode(['success' => false, 'message' => 'Jenis kendaraan tidak ditemukan']);
    exit;
}

// Get active tariff
$query = "SELECT * FROM tarif_parkir WHERE jenis_kendaraan = ? AND status = 'Aktif' LIMIT 1";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("s", $jenis);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $tarif = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'tarif' => $tarif
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Tarif tidak ditemukan'
    ]);
}
?>