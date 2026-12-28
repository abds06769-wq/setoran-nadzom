<?php
require 'koneksi.php';
require 'data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Jika tombol "Hapus Semua" diklik
    if (isset($_POST['hapus'])) {
        $conn->query('DELETE FROM setoran');
        header('Location: setoran.php');
        exit;
    }

    // Jika tombol "Hapus" per baris diklik
    if (isset($_POST['hapus_satu'])) {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $conn->prepare('DELETE FROM setoran WHERE id = ?');

            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
            }
        }

        header('Location: setoran.php');
        exit;
    }

    // Ambil & ubah tipe data input form
    $nama       = trim($_POST['nama'] ?? '');
    $kitab      = $_POST['kitab'] ?? '';
    $jumlahBait = (int) ($_POST['jumlah_bait'] ?? 0);
    $nilai      = (float) ($_POST['nilai'] ?? 0);
    $lulus      = ($nilai >= 75.0);
    $lulusDb    = $lulus ? 1 : 0;
    $catatan    = trim($_POST['catatan'] ?? '');
    $catatan    = ($catatan !== '') ? $catatan : null;

    if ($nama !== '' && in_array($kitab, $daftarKitab, true) && $jumlahBait > 0 && $nilai >= 0 && $nilai <= 100) {
        if (isset($_POST['update'])) {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id) {
                $stmt = $conn->prepare(
                    'UPDATE setoran SET nama = ?, kitab = ?, jumlah_bait = ?, nilai = ?, lulus = ?, catatan = ? WHERE id = ?'
                );

                if ($stmt) {
                    $stmt->bind_param('ssidisi', $nama, $kitab, $jumlahBait, $nilai, $lulusDb, $catatan, $id);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        } else {
            $stmt = $conn->prepare(
                'INSERT INTO setoran (nama, kitab, jumlah_bait, nilai, lulus, catatan) VALUES (?, ?, ?, ?, ?, ?)'
            );

            if ($stmt) {
                $stmt->bind_param('ssidis', $nama, $kitab, $jumlahBait, $nilai, $lulusDb, $catatan);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}

header('Location: setoran.php');
exit;