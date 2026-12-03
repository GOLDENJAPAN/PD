<?php
// =====================================
// LOG AKTIVITAS
// =====================================

function catatLog($pesan) {

    $waktu = date("Y-m-d H:i:s");

    // Menghindari baris baru dalam pesan
    $pesan = str_replace(
        ["\r", "\n"],
        " ",
        $pesan
    );

    $f = fopen(__DIR__ . "/log.txt", "a");

    if ($f === false) {
        return false;
    }

    fwrite($f, "[$waktu] $pesan" . PHP_EOL);

    fclose($f);

    return true;
}

// Mencatat aktivitas
catatLog("Login berhasil: budi");
catatLog("Login gagal: andi");

// Membaca log
$file = __DIR__ . "/log.txt";

echo "<h2>Log Aktivitas</h2>";

$f = fopen($file, "r");

if ($f === false) {
    exit("Gagal membaca file log.");
}

while (($baris = fgets($f)) !== false) {
    echo htmlspecialchars(trim($baris)) . "<br>";
}

fclose($f);
?>