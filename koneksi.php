<?php
// keterangan Konfigurasi server MySQL (sesuai default XAMPP)
$host = 'localhost';
$user = 'root';
$pass = ''; //ini keterangan Isi password jika MySQL kamu memakai password (misal: 'rahasia')
$db   = 'db_nadzom'; // Nama database yang dibuat dari database.sql

//ini keterangan Membuat koneksi ke MySQL menggunakan ekstensi mysqli
$conn = new mysqli($host, $user, $pass, $db);

// kalo ini cara Cek jika koneksi gagal hentikan program dan tampilkan pesan error
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

//ket. Atur karakter ke utf8mb4 agar teks tersimpan dengan baik
$conn->set_charset('utf8mb4');
