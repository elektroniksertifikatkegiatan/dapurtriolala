<?php
// File: config/database.php

// SET TIMEZONE GLOBAL PHP KE WITA (Asia/Makassar)
date_default_timezone_set('Asia/Makassar'); 

// Konfigurasi Database
$host = 'localhost';
$user = 'aioaomjk_elinktech';
$pass = 'VBY.lN.nntH~qHoT'; 
$db   = 'aioaomjk_db_dapurkusuma'; 

// Membuat Koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek Koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 1. Set Charset agar support emoji
$conn->set_charset("utf8mb4");

// 2. PAKSA WAKTU DATABASE KE WITA (UTC+8)
// Ini penting agar fungsi SQL seperti NOW() mengikuti jam WITA, bukan jam server Jakarta/USA
try {
    $conn->query("SET time_zone = '+08:00'");
} catch (Exception $e) {
    // Jika server tidak mengizinkan set timezone (jarang terjadi), biarkan default
}

// Helper Function: Format Rupiah
function formatRupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

// Helper Function: Format Tanggal Indo (Lengkap dengan Jam WITA)
function formatTanggal($tanggal){
    // Pastikan input tanggal dikonversi ke timestamp yang benar
    $time = strtotime($tanggal);
    return date('d M Y, H:i', $time) . ' WITA';
}
?>