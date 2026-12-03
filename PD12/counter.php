<?php
// =====================================
// CODE 3: COUNTER PENGUNJUNG
// =====================================

$file = __DIR__ . "/counter.txt";
$jumlah = 0;

// Membaca angka lama jika file sudah ada
if (file_exists($file)) {

    $f = fopen($file, "r");

    if ($f === false) {
        exit("Gagal membuka file counter.");
    }

    $isi = fread($f, 20);

    fclose($f);

    $jumlah = (int) $isi;
}

// Menambah jumlah pengunjung
$jumlah++;

// Menyimpan angka baru
$f = fopen($file, "w");

if ($f === false) {
    exit("Gagal menyimpan counter.");
}

fwrite($f, (string) $jumlah);

fclose($f);

// Menampilkan hasil
echo "<h2>Counter Pengunjung</h2>";
echo "Anda pengunjung ke-" . $jumlah;
?>