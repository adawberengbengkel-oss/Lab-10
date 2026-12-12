<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Siswa.php';
require_once __DIR__ . '/src/Kelas.php';

// Identitas: Rabiatul Adawiyah (24.24.032999) - PTI UMPR

$kelas = new Kelas('PTI-A');
$kelas->tambahSiswa(new Siswa('24.24.032999', 'Rabiatul Adawiyah'));
$kelas->tambahSiswa(new Siswa('24.24.030002', 'Andi'));

echo "Kelas: {$kelas->getNama()} | Jumlah Siswa: {$kelas->jumlahSiswa()}" . PHP_EOL;
print_r($kelas->daftarNama());
