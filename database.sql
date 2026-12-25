
-- 1. Buat database jika belum ada, lalu pilih database tersebut
CREATE DATABASE IF NOT EXISTS db_nadzom;
USE db_nadzom;

-- 2. Buat tabel 'setoran' dengan tipe kolom yang sesuai tipe data PHP
CREATE TABLE IF NOT EXISTS setoran (
    id INT AUTO_INCREMENT PRIMARY KEY,               -- int: ID unik otomatis
    nama VARCHAR(100) NOT NULL,                      -- string: nama santri
    kitab VARCHAR(100) NOT NULL,                     -- string: nama kitab nadzom
    jumlah_bait INT NOT NULL,                        -- int: jumlah bait yang disetor
    nilai FLOAT NOT NULL,                            -- float: nilai kelancaran (contoh 85.5)
    lulus TINYINT(1) NOT NULL,                       -- bool: 1 = Lulus (true), 0 = Ulang (false)
    catatan VARCHAR(255) NULL,                       -- string/null: boleh kosong (NULL)
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- waktu pencatatan otomatis
);
