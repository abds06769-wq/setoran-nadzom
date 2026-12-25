<?php
/*
 * FILE: setoran.php
 * FUNGSI: Halaman daftar setoran hafalan nadzom dari MySQL.
 * ALUR: Muat koneksi -> ambil baris tabel setoran dari MySQL -> tampilkan HTML.
 */

// ALUR 1 Panggil koneksi database MySQL
require 'koneksi.php';

// ALUR 2 Ambil semua data setoran dari MySQL (diurutkan dari yang terbaru)
$hasil = $conn->query('SELECT * FROM setoran ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setoran Nadzom - Buku Setoran Nadzom</title>
  <!-- Hubungkan tampilan CSS dari file terpisah -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="header-utama">
    <img src="https://i0.wp.com/www.uim.ac.id/wp-content/uploads/2025/10/Logo_Universitas_Islam_Madura.png?ssl=1" alt="Logo" class="logo">
    <div class="header-text">
      <h1>Buku Setoran Hafalan Nadzom</h1>
      <p class="subjudul">Daftar Setoran &amp; Evaluasi Hafalan Santri</p>
    </div>
  </div>

  <!-- Menu Navigasi -->
  <nav class="nav-menu">
    <a href="index.php" class="nav-link">Struktur Kelas</a>
    <a href="setoran.php" class="nav-link active">Setoran Nadzom</a>
  </nav>

  <!-- ALUR 3 TABEL DATA (menampilkan seluruh baris dari MySQL) -->
  <div class="card">
    <div class="header-tabel">
      <h2>Daftar Setoran</h2>
      <a href="tambah.php" class="btn-tambah">+ Tambah Setoran</a>
    </div>
    <div class="table-wrapper">
      <table>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Kitab</th>
          <th>Bait (int)</th>
          <th>Nilai (float)</th>
          <th>Lulus (bool)</th>
          <th>Catatan (null)</th>
          <th>Aksi</th>
        </tr>

        <?php if (!$hasil || $hasil->num_rows === 0): ?>
          <tr>
            <td colspan="8">Belum ada data.</td>
          </tr>
        <?php else: ?>
          <?php $no = 1; ?>
          <?php while ($row = $hasil->fetch_assoc()): ?>
            <?php
            // Konversi tipe data dari MySQL ke tipe data PHP agar jelas saat ditampilkan
            $jumlahBait = (int) $row['jumlah_bait'];
            $nilai      = (float) $row['nilai'];
            $lulus      = (bool) $row['lulus'];
            $catatan    = $row['catatan']; // Bernilai null jika kolom DB NULL
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['kitab']) ?></td>
              <td><?= $jumlahBait ?></td>
              <td><?= $nilai ?></td>
              <td><?= $lulus ? 'Lulus (true)' : 'Ulang (false)' ?></td>
              <td><?= $catatan === null ? 'null' : htmlspecialchars($catatan) ?></td>
              <td>
                <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn-edit">Edit</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </table>
    </div>

    <!-- Tombol hapus semua data (hanya muncul jika tabel tidak kosong) -->
    <?php if ($hasil && $hasil->num_rows > 0): ?>
      <form method="POST" action="proses.php" onsubmit="return confirm('Yakin ingin menghapus semua data setoran?');">
        <button type="submit" name="hapus" value="1" class="btn-hapus">Hapus Semua</button>
      </form>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
