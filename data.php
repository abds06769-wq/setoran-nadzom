<?php
/**
 * FILE: data.php
 * FUNGSI: Menyimpan data pilihan kitab nadzom dan data struktur kelas.
 * ALUR: Dipanggil di index.php (struktur kelas), tambah.php/edit.php (dropdown kitab), dan proses.php (validasi).
 */

// Tipe data ARRAY: daftar pilihan kitab nadzom
$daftarKitab = [
    'Aqidatul Awam',
    'Tuhfatul Athfal',
    'Imrithi',
    'Alfiyah Ibnu Malik',
];

// Informasi kelas yang tampil di halaman awal (silakan ubah sesuai kelas kamu)
$infoKelas = [
    'nama_kelas'     => 'TEKNIK INFORMATIKA',
    'tahun_ajaran'   => '2025/2029',
];

// Struktur organisasi kelas (ubah nama & jabatan sesuai data asli)
$strukturKelas = [
    'wali_kelas' => [
        'jabatan' => 'Wali Kelas',
        'nama'    => 'Siti Mukamilah',
        'ket'     => 'Pembimbing Utama',
    ],
    'inti' => [
        [
            'jabatan' => 'Ketua Kelas',
            'nama'    => 'Moh lutvi',
            'ket'     => 'Koordinator Kelas',
        ],
        [
            'jabatan' => 'Wakil Ketua',
            'nama'    => 'Abd salam',
            'ket'     => 'Pendamping Ketua',
        ],
    ],
    'sekretaris_bendahara' => [
        [
            'jabatan' => 'Sekretaris',
            'nama'    => 'Siti Aisyah',
            'ket'     => 'Administrasi & Absensi',
        ],
        [
            'jabatan' => 'Bendahara',
            'nama'    => 'Nurul Hidayah',
            'ket'     => 'Keuangan Kas Kelas',
        ],
    ],
    'seksi' => [
        [
            'jabatan' => 'Seksi Pendidikan',
            'nama'    => 'Hasan Basri',
            'ket'     => 'Jadwal Belajar & Nadzom',
        ],
        [
            'jabatan' => 'Seksi Kebersihan',
            'nama'    => 'Fatimah Zahra',
            'ket'     => 'Piket & Kerapian',
        ],
        [
            'jabatan' => 'Seksi Keamanan',
            'nama'    => 'Zainul Arifin',
            'ket'     => 'Ketertiban Kelas',
        ],
        [
            'jabatan' => 'Seksi Humas',
            'nama'    => 'Dewi Kartika',
            'ket'     => 'Informasi & Perlengkapan',
        ],
    ],
];
