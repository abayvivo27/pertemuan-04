<?php

declare(strict_types=1);

require_once __DIR__ . '/Semester.php';
require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.032095', 'M. Fitriannur Akbar', 'Pendidikan Teknologi Informasi', 3.85),
    new Mahasiswa('24.24.032096', 'Rina Kartika', 'Pendidikan Teknologi Informasi', 3.25),
    new Mahasiswa('24.24.032097', 'Budi Santoso', 'Pendidikan Teknologi Informasi', 2.85),
];

$semesterAktif = Semester::from('ganjil');
echo "=== {$semesterAktif->label()} | Batas SKS: " . Mahasiswa::BATAS_SKS . " ===\n";

foreach ($mahasiswaList as $mhs) {
    echo $mhs->info() . "\n";
}

echo "Total object Mahasiswa yang dibuat: " . Mahasiswa::getJumlah() . "\n\n";

$produk = new Produk('Modul Praktikum PBO', 45000, 4);
echo "Produk: {$produk->nama} | Total Nilai: {$produk->totalNilai()}\n";

/*
 * Bukti error saat mengubah properti readonly ($nim):
 * $mahasiswaList[0]->nim = '24.24.000000';
 * -> Fatal error: Uncaught Error: Cannot modify readonly property Mahasiswa::$nim
 */
