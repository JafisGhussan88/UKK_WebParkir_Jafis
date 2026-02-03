<?php
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "DELETE FROM kendaraan WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: ../index.php?status=success&message=Data berhasil dihapus');
    } else {
        header('Location: ../index.php?status=error&message=Gagal menghapus data');
    }
} else {
    header('Location: ../index.php');
}
?>