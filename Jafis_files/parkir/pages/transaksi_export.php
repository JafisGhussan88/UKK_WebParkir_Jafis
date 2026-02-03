<?php
require_once '../config/database.php';

// Set header untuk file CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=rekap_transaksi_' . date('Ymd_His') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Header CSV
fputcsv($output, ['Tanggal', 'No. Plat', 'Jenis Kendaraan', 'Jenis Transaksi', 'Jumlah', 'Metode Bayar', 'Status', 'Keterangan']);

// Filter dari parameter
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-d');
$tanggal_selesai = $_GET['tanggal_selesai'] ?? date('Y-m-d');

// Query data
$query = "SELECT 
            DATE(t.created_at) as tanggal,
            k.nomor_plat,
            k.jenis_kendaraan,
            t.jenis_transaksi,
            t.jumlah,
            t.metode_pembayaran,
            t.status,
            t.keterangan
          FROM transaksi t
          LEFT JOIN kendaraan k ON t.kendaraan_id = k.id
          WHERE DATE(t.created_at) BETWEEN ? AND ?
          ORDER BY t.created_at DESC";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt->execute();
$result = $stmt->get_result();

// Write data
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['tanggal'],
        $row['nomor_plat'] ?? '-',
        $row['jenis_kendaraan'] ?? '-',
        $row['jenis_transaksi'],
        $row['jumlah'],
        $row['metode_pembayaran'],
        $row['status'],
        $row['keterangan']
    ]);
}

// Write summary
fputcsv($output, []); // Empty row
fputcsv($output, ['SUMMARY']);
fputcsv($output, ['Periode', $tanggal_mulai . ' s/d ' . $tanggal_selesai]);

// Get summary
$query_summary = "SELECT 
                    COUNT(*) as total_transaksi,
                    SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) as total_pendapatan,
                    SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) as total_pengeluaran,
                    SUM(jumlah) as total_keseluruhan
                  FROM transaksi
                  WHERE DATE(created_at) BETWEEN ? AND ?";
$stmt_summary = $koneksi->prepare($query_summary);
$stmt_summary->bind_param("ss", $tanggal_mulai, $tanggal_selesai);
$stmt_summary->execute();
$result_summary = $stmt_summary->get_result();
$summary = $result_summary->fetch_assoc();

fputcsv($output, ['Total Transaksi', $summary['total_transaksi'] ?? 0]);
fputcsv($output, ['Total Pendapatan', $summary['total_pendapatan'] ?? 0]);
fputcsv($output, ['Total Pengeluaran', $summary['total_pengeluaran'] ?? 0]);
fputcsv($output, ['Total Keseluruhan', $summary['total_keseluruhan'] ?? 0]);

fclose($output);
exit;