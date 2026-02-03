<?php
session_start();

// Cek jika user belum login, redirect ke login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit;
    }
}

// Cek level akses
function checkAccess($allowed_levels = []) {
    checkLogin();
    
    if (!in_array($_SESSION['user_level'], $allowed_levels)) {
        $_SESSION['error'] = 'Akses ditolak! Anda tidak memiliki izin.';
        header('Location: ../index.php');
        exit;
    }
}

// Get user data from session
function getUserData() {
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'nama_lengkap' => $_SESSION['nama_lengkap'],
            'level' => $_SESSION['user_level']
        ];
    }
    return null;
}
?>