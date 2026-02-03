<?php
require_once 'database.php';

// Fungsi login
function login($username, $password) {
    global $koneksi;
    
    $query = "SELECT * FROM users WHERE username = ? AND status = 'Aktif'";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['user_level'] = $user['level'];
            
            return true;
        }
    }
    
    return false;
}

// Fungsi logout
function logout() {
    session_destroy();
    header('Location: ../login.php');
    exit;
}

// Fungsi register user baru (hanya admin)
function registerUser($data) {
    global $koneksi;
    
    $username = $data['username'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $nama_lengkap = $data['nama_lengkap'];
    $level = $data['level'];
    $status = $data['status'];
    
    $query = "INSERT INTO users (username, password, nama_lengkap, level, status) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sssss", $username, $password, $nama_lengkap, $level, $status);
    
    return $stmt->execute();
}
?>