<?php
// =====================================
// CODE 1: MENULIS DAN MEMBACA FILE
// CODE 2: MODE a DAN fgets()
// =====================================

$file = __DIR__ . "/catatan.txt";

// CODE 1: Menulis ke file menggunakan mode w
$f = fopen($file, "w");

if ($f === false) {
    exit("Gagal membuka file untuk ditulis.");
}

$jumlah = fwrite($f, "Belajar PHP itu seru." . PHP_EOL);

fwrite($f, "File handling dimulai hari ini." . PHP_EOL);

fclose($f);

echo "<h2>Code 1: Tulis dan Baca File</h2>";

echo "Baris pertama tertulis: " . $jumlah . " byte<br>";

// Membaca seluruh isi file
$f = fopen($file, "r");

if ($f === false) {
    exit("Gagal membuka file untuk dibaca.");
}

$ukuran = filesize($file);

if ($ukuran > 0) {
    $isi = fread($f, $ukuran);
} else {
    $isi = "";
}

fclose($f);

echo "<pre>" . htmlspecialchars($isi) . "</pre>";

echo "<hr>";

// CODE 2: Menambahkan isi menggunakan mode a
$f = fopen($file, "a");

if ($f === false) {
    exit("Gagal membuka file untuk ditambahkan.");
}

fwrite($f, "Baris tambahan." . PHP_EOL);

fclose($f);

// Membaca file baris demi baris
echo "<h2>Code 2: Mode a dan fgets()</h2>";

$f = fopen($file, "r");

if ($f === false) {
    exit("Gagal membuka file.");
}

$no = 0;

while (($baris = fgets($f)) !== false) {
    $no++;

    echo $no . ". " . htmlspecialchars(trim($baris)) . "<br>";
}

fclose($f);
?>