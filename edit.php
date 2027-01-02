<?php
require 'koneksi.php';
require 'data.php';

function e($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Ambil ID dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('ID tidak valid.');
}

// Ambil data berdasarkan ID
$stmt = $conn->prepare('SELECT * FROM setoran WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die('Data tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Setoran Nadzom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="header-utama">
    <img src="https://i0.wp.com/www.uim.ac.id/wp-content/uploads/2025/10/Logo_Universitas_Islam_Madura.png?ssl=1" alt="Logo" class="logo">
    <div class="header-text">
      <h1>Edit Setoran Hafalan Nadzom</h1>
      <p class="subjudul">Perbarui Data Setoran Santri</p>
    </div>
  </div>

  <!-- Menu Navigasi -->
  <nav class="nav-menu">
    <a href="index.php" class="nav-link">Struktur Kelas</a>
    <a href="setoran.php" class="nav-link active">Setoran Nadzom</a>
  </nav>

  <div class="card">
    <form method="POST" action="proses.php">
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

      <label>Nama Santri (string)</label>
      <input type="text" name="nama" value="<?= e($data['nama']) ?>" required>

      <label>Kitab (array)</label>
      <select name="kitab" required>
        <?php foreach ($daftarKitab as $kitab): ?>
          <option value="<?= e($kitab) ?>" <?= $kitab === $data['kitab'] ? 'selected' : '' ?>>
            <?= e($kitab) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Jumlah Bait (int)</label>
      <input type="number" name="jumlah_bait" min="1" value="<?= (int) $data['jumlah_bait'] ?>" required>

      <label>Nilai (float)</label>
      <input type="number" name="nilai" min="0" max="100" step="0.5" value="<?= (float) $data['nilai'] ?>" required>

      <label>Catatan (null jika kosong)</label>
      <input type="text" name="catatan" value="<?= e($data['catatan']) ?>" placeholder="Opsional">

      <button type="submit" name="update" value="1">Simpan Perubahan</button>
      <a href="setoran.php" class="btn-kembali">Kembali ke Daftar</a>
    </form>
  </div>
</div>

<script src="tema.js"></script>
</body>
</html>