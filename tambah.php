<?php
// Panggil data.php supaya variabel $daftarKitab tersedia untuk dropdown <select>
require 'data.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Setoran Nadzom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="header-utama">
    <img src="https://i0.wp.com/www.uim.ac.id/wp-content/uploads/2025/10/Logo_Universitas_Islam_Madura.png?ssl=1" alt="Logo" class="logo">
    <div class="header-text">
      <h1>Tambah Setoran Hafalan Nadzom</h1>
      <p class="subjudul">Input Data Setoran Santri</p>
    </div>
  </div>

  <!-- Menu Navigasi -->
  <nav class="nav-menu">
    <a href="index.php" class="nav-link">Struktur Kelas</a>
    <a href="setoran.php" class="nav-link active">Setoran Nadzom</a>
  </nav>

  <div class="card">
    <!-- Saat tombol Simpan diklik, data dikirim ke proses.php -->
    <form method="POST" action="proses.php">
      <label>Nama Santri (string)</label>
      <input type="text" name="nama" required>

      <label>Kitab (array)</label>
      <select name="kitab" required>
        <?php foreach ($daftarKitab as $kitab): ?>
          <option value="<?= htmlspecialchars($kitab) ?>">
            <?= htmlspecialchars($kitab) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Jumlah Bait (int)</label>
      <input type="number" name="jumlah_bait" min="1" value="10" required>

      <label>Nilai (float)</label>
      <input type="number" name="nilai" min="0" max="100" step="0.5" value="85.5" required>

      <label>Catatan (null jika kosong)</label>
      <input type="text" name="catatan" placeholder="Opsional">

      <button type="submit">Simpan</button>
      <!-- Tombol link untuk kembali ke halaman tabel -->
      <a href="setoran.php" class="btn-kembali">Kembali ke Daftar</a>
    </form>
  </div>
</div>

</body>
</html>