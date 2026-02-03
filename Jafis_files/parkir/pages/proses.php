<?php
require_once '../config/database.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'tambah':
        // CREATE dengan slot
        $nomor_plat = $_POST['nomor_plat'];
        $jenis_kendaraan = $_POST['jenis_kendaraan'];
        $tanggal_masuk = $_POST['tanggal_masuk'];
        $slot_id = $_POST['slot_id'];
        
        // Mulai transaction
        $koneksi->begin_transaction();
        
        try {
            // Insert kendaraan
            $query1 = "INSERT INTO kendaraan (nomor_plat, jenis_kendaraan, tanggal_masuk, status, slot_id) 
                      VALUES (?, ?, ?, 'Masuk', ?)";
            $stmt1 = $koneksi->prepare($query1);
            $stmt1->bind_param("sssi", $nomor_plat, $jenis_kendaraan, $tanggal_masuk, $slot_id);
            $stmt1->execute();
            $kendaraan_id = $stmt1->insert_id;
            
            // Update slot menjadi terisi
            $query2 = "UPDATE slot_parkir SET 
                      status = 'Terisi', 
                      kendaraan_id = ? 
                      WHERE id = ?";
            $stmt2 = $koneksi->prepare($query2);
            $stmt2->bind_param("ii", $kendaraan_id, $slot_id);
            $stmt2->execute();
            
            // Update tersedia di area
            $query3 = "UPDATE area_parkir a
                      JOIN slot_parkir s ON a.id = s.area_id
                      SET a.tersedia = a.tersedia - 1
                      WHERE s.id = ?";
            $stmt3 = $koneksi->prepare($query3);
            $stmt3->bind_param("i", $slot_id);
            $stmt3->execute();
            
            $koneksi->commit();
            header('Location: ../index.php?status=success&message=Data berhasil ditambahkan');
        } catch (Exception $e) {
            $koneksi->rollback();
            header('Location: tambah.php?status=error&message=Gagal menambahkan data');
        }
        break;
        
    case 'edit':
        // UPDATE
        $id = $_POST['id'];
        $nomor_plat = $_POST['nomor_plat'];
        $jenis_kendaraan = $_POST['jenis_kendaraan'];
        $status = $_POST['status'];
        $biaya = $_POST['biaya'] ?? null;
        
        $query = "UPDATE kendaraan SET 
                  nomor_plat = ?, 
                  jenis_kendaraan = ?, 
                  status = ?, 
                  biaya = ? 
                  WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssdi", $nomor_plat, $jenis_kendaraan, $status, $biaya, $id);
        
        if ($stmt->execute()) {
            header('Location: ../index.php?status=success&message=Data berhasil diupdate');
        } else {
            header('Location: edit.php?id=' . $id . '&status=error&message=Gagal mengupdate data');
        }
        break;
        
    case 'keluar':
        // UPDATE STATUS KELUAR dengan update slot
        $id = $_GET['id'];
        $biaya = $_POST['biaya'] ?? 0;
        
        // Mulai transaction
        $koneksi->begin_transaction();
        
        try {
            // Update kendaraan
            $query1 = "UPDATE kendaraan SET 
                      status = 'Keluar', 
                      tanggal_keluar = NOW(),
                      biaya = ? 
                      WHERE id = ?";
            $stmt1 = $koneksi->prepare($query1);
            $stmt1->bind_param("di", $biaya, $id);
            $stmt1->execute();
            
            // Dapatkan slot_id dari kendaraan
            $query2 = "SELECT slot_id FROM kendaraan WHERE id = ?";
            $stmt2 = $koneksi->prepare($query2);
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $result = $stmt2->get_result();
            $kendaraan = $result->fetch_assoc();
            $slot_id = $kendaraan['slot_id'];
            
            if ($slot_id) {
                // Update slot menjadi tersedia
                $query3 = "UPDATE slot_parkir SET 
                          status = 'Tersedia', 
                          kendaraan_id = NULL 
                          WHERE id = ?";
                $stmt3 = $koneksi->prepare($query3);
                $stmt3->bind_param("i", $slot_id);
                $stmt3->execute();
                
                // Update tersedia di area
                $query4 = "UPDATE area_parkir a
                          JOIN slot_parkir s ON a.id = s.area_id
                          SET a.tersedia = a.tersedia + 1
                          WHERE s.id = ?";
                $stmt4 = $koneksi->prepare($query4);
                $stmt4->bind_param("i", $slot_id);
                $stmt4->execute();
            }
            
            $koneksi->commit();
            header('Location: ../index.php?status=success&message=Kendaraan berhasil keluar');
        } catch (Exception $e) {
            $koneksi->rollback();
            header('Location: ../index.php?status=error&message=Gagal update status keluar');
        }
        break;
        
    default:
        header('Location: ../index.php');
        break;


        case 'keluar':
    // UPDATE STATUS KELUAR dengan otomatis hitung biaya
    $id = $_GET['id'];
    
    $koneksi->commit();
    // Redirect ke halaman struk
    header('Location: cetak_struk.php?id=' . $id . '&print=true');
    exit;
    
    // Get kendaraan data
    $query_kendaraan = "SELECT *, TIMESTAMPDIFF(HOUR, tanggal_masuk, NOW()) as lama_jam 
                        FROM kendaraan WHERE id = ?";
    $stmt_kendaraan = $koneksi->prepare($query_kendaraan);
    $stmt_kendaraan->bind_param("i", $id);
    $stmt_kendaraan->execute();
    $result_kendaraan = $stmt_kendaraan->get_result();
    $kendaraan = $result_kendaraan->fetch_assoc();
    
    // Get tarif
    $query_tarif = "SELECT * FROM tarif_parkir 
                    WHERE jenis_kendaraan = ? AND status = 'Aktif' 
                    LIMIT 1";
    $stmt_tarif = $koneksi->prepare($query_tarif);
    $stmt_tarif->bind_param("s", $kendaraan['jenis_kendaraan']);
    $stmt_tarif->execute();
    $result_tarif = $stmt_tarif->get_result();
    $tarif = $result_tarif->fetch_assoc();
    
    // Calculate biaya
    $lama_jam = $kendaraan['lama_jam'];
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
    
    // Mulai transaction
    $koneksi->begin_transaction();
    
    try {
        // Update kendaraan
        $query1 = "UPDATE kendaraan SET 
                  status = 'Keluar', 
                  tanggal_keluar = NOW(),
                  biaya = ? 
                  WHERE id = ?";
        $stmt1 = $koneksi->prepare($query1);
        $stmt1->bind_param("di", $biaya, $id);
        $stmt1->execute();
        
        // Dapatkan slot_id dari kendaraan
        $query2 = "SELECT slot_id FROM kendaraan WHERE id = ?";
        $stmt2 = $koneksi->prepare($query2);
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $kendaraan_data = $result2->fetch_assoc();
        $slot_id = $kendaraan_data['slot_id'];
        
        if ($slot_id) {
            // Update slot menjadi tersedia
            $query3 = "UPDATE slot_parkir SET 
                      status = 'Tersedia', 
                      kendaraan_id = NULL 
                      WHERE id = ?";
            $stmt3 = $koneksi->prepare($query3);
            $stmt3->bind_param("i", $slot_id);
            $stmt3->execute();
            
            // Update tersedia di area
            $query4 = "UPDATE area_parkir a
                      JOIN slot_parkir s ON a.id = s.area_id
                      SET a.tersedia = a.tersedia + 1
                      WHERE s.id = ?";
            $stmt4 = $koneksi->prepare($query4);
            $stmt4->bind_param("i", $slot_id);
            $stmt4->execute();
        }
        
        $koneksi->commit();
        header('Location: ../index.php?status=success&message=Kendaraan berhasil keluar. Biaya: Rp ' . number_format($biaya, 0, ',', '.'));
    } catch (Exception $e) {
        $koneksi->rollback();
        header('Location: ../index.php?status=error&message=Gagal update status keluar');
    }
    break;
}
?>