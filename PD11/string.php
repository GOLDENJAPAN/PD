<?php
// =====================================
// CODE 1: STRING DAN MANIPULASINYA
// =====================================

echo "<h2>Code 1: Manipulasi String</h2>";

// 1. strlen() dan trim()
$kalimat = "  Belajar PHP Itu Seru  ";

echo "Panjang string: " . strlen($kalimat) . "<br>";
echo "Panjang setelah trim: " . strlen(trim($kalimat)) . "<br>";

// 2. strtoupper() dan strtolower()
echo strtoupper($kalimat) . "<br>";
echo strtolower(trim($kalimat)) . "<br>";

echo "<hr>";

// 3. substr()
$kode = "INF-2026-0042";

echo "Kode awal: " . $kode . "<br>";
echo "Tiga karakter pertama: " . substr($kode, 0, 3) . "<br>";
echo "Tahun: " . substr($kode, 4, 4) . "<br>";
echo "Empat karakter terakhir: " . substr($kode, -4) . "<br>";
echo "Mulai indeks 4: " . substr($kode, 4) . "<br>";

echo "<hr>";

// 4. Penerapan username dan inisial
$nama = trim("  Budi Santoso  ");

$kata = explode(" ", $nama);
$depan = $kata[0];
$belakang = end($kata);

$inisial = strtoupper(
    substr($depan, 0, 1) . substr($belakang, 0, 1)
);

$username = strtolower(
    substr($depan, 0, 4) . substr($belakang, 0, 3)
);

echo "Nama: " . $nama . "<br>";
echo "Inisial: " . $inisial . "<br>";
echo "Username: " . $username . "<br>";

echo "<hr>";

// 5. Menyamarkan nomor HP
$hp = "081234567890";

$hpSamar = substr($hp, 0, 4)
    . str_repeat("*", strlen($hp) - 7)
    . substr($hp, -3);

echo "Nomor HP: " . $hpSamar . "<br>";

// 6. Menyamarkan email
$email = "budi@kampus.ac.id";
$at = strpos($email, "@");

$emailSamar = substr($email, 0, 2)
    . str_repeat("*", $at - 2)
    . substr($email, $at);

echo "Email: " . $emailSamar . "<br>";
?>