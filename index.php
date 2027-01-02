<?php

require 'data.php';

function esc($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struktur Kelas - <?= esc($infoKelas['nama_kelas']) ?></title>
  <!-- Hubungkan tampilan CSS dari file terpisah -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="header-utama">
    <img src="https://pbs.twimg.com/profile_images/1150011015045586944/3St_Mtpj_400x400.jpg" alt="Logo" class="logo">
    <div class="header-text">
      <h1>Struktur Organisasi Kelas</h1>
      <p class="subjudul"><?= esc($infoKelas['nama_kelas']) ?> &bull; Tahun Ajaran <?= esc($infoKelas['tahun_ajaran']) ?></p>
    </div>
    <button type="button" id="toggle-tema" class="btn-tema">Mode Gelap</button>
  </div>


    <!-- Visi & Misi Pondok Pesantren -->
  <div class="card visi-misi-card">
     <img src="https://pbs.twimg.com/profile_images/1150011015045586944/3St_Mtpj_400x400.jpg" alt="Logo" class="logo">
    <div class="visi-misi-header">
      <span class="jabatan-badge">Visi &amp; Misi</span>
      <h2><?= esc($visiMisi['lembaga']) ?></h2>
    </div>

    <div class="visi-misi-grid">
      <div class="visi-box">
        <h3>Visi</h3>
        <p><?= esc($visiMisi['visi']) ?></p>
      </div>

      <div class="misi-box">
        <h3>Misi</h3>
        <ol class="misi-list">
          <?php foreach ($visiMisi['misi'] as $poin): ?>
            <li><?= esc($poin) ?></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>

  <!-- Menu Navigasi -->
  <nav class="nav-menu">
    <a href="index.php" class="nav-link active">Struktur Kelas</a>
    <a href="setoran.php" class="nav-link">Setoran Nadzom</a>
  </nav>

  <!-- Bagan Struktur Kelas -->
     <div class="struktur-wrapper">
      <!-- Tingkat Wali Kelas -->
      <div class="struktur-level level-wali">
        <div class="struktur-card card-wali">
          <span class="jabatan-badge"><?= esc($strukturKelas['wali_kelas']['jabatan']) ?></span>
          <h3><?= esc($strukturKelas['wali_kelas']['nama']) ?></h3>
     <p><?= esc($strukturKelas['wali_kelas']['ket']) ?></p>
         </div>
      </div>

      <div class="struktur-garis-vertikal"></div>

      <!-- Tingkat {2} Ketua & Wakil Ketua -->
      <div class="struktur-level level-dua">
        <?php foreach ($strukturKelas['inti'] as $pengurus): ?>
          <div class="struktur-card card-inti">
         <span class="jabatan-badge"><?= esc($pengurus['jabatan']) ?></span>
            <h3><?= esc($pengurus['nama']) ?></h3>
            <p><?= esc($pengurus['ket']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="struktur-garis-vertikal"></div>

      <!-- Tingkat 3: Sekretaris & Bendahara -->
      <div class="struktur-level level-dua">
        <?php foreach ($strukturKelas['sekretaris_bendahara'] as $pengurus): ?>
          <div class="struktur-card card-pengurus">
            <span class="jabatan-badge"><?= esc($pengurus['jabatan']) ?></span>
      <h3><?= esc($pengurus['nama']) ?></h3>
            <p><?= esc($pengurus['ket']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="struktur-garis-vertikal"></div>

      <!-- Tingkat 4: Seksi-Seksi -->
      <div class="struktur-seksi-judul">Seksi &amp; Bidang Kelas</div>
      <div class="struktur-level level-seksi">
        <?php foreach ($strukturKelas['seksi'] as $seksi): ?>
          <div class="struktur-card card-seksi">
            <span class="jabatan-badge"><?= esc($seksi['jabatan']) ?></span>
        <h3><?= esc($seksi['nama']) ?></h3>
            <p><?= esc($seksi['ket']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>


  </div>
</div>

<script src="tema.js"></script>
</body>
</html>
