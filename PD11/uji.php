<?php
// =====================================
// CODE 2: PROGRAM PENGUJI STRING
// =====================================

function uji($nama, $aktual, $harapan) {
    return [
        "nama" => $nama,
        "aktual" => var_export($aktual, true),
        "harapan" => var_export($harapan, true),
        "lulus" => $aktual === $harapan
    ];
}

$hasil = [
    uji("strlen", strlen("Pemrograman"), 11),

    uji("strtoupper", strtoupper("php dasar"), "PHP DASAR"),

    uji("strtolower", strtolower("PHP DASAR"), "php dasar"),

    uji("substr (awal)", substr("Pemrograman", 0, 4), "Pemr"),

    uji("substr (tanpa panjang)", substr("Pemrograman", 4), "ograman"),

    uji("substr (negatif)", substr("Pemrograman", -3), "man"),

    uji("substr (tengah)", substr("Pemrograman", 2, 5), "mrogr"),

    uji("substr (di luar teks)", substr("PHP", 10), ""),

    // Sengaja FAIL: strlen menghitung byte
    uji("strlen teks UTF-8", strlen("Café"), 4),

    uji("mb_strlen teks UTF-8", mb_strlen("Café", "UTF-8"), 4)
];

$total = count($hasil);
$lulus = 0;

echo "<h2>Hasil Pengujian String</h2>";

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>Status</th>
        <th>Pengujian</th>
        <th>Aktual</th>
        <th>Harapan</th>
      </tr>";

foreach ($hasil as $data) {

    if ($data["lulus"]) {
        $status = "PASS";
        $lulus++;
    } else {
        $status = "FAIL";
    }

    echo "<tr>";
    echo "<td>" . $status . "</td>";
    echo "<td>" . htmlspecialchars($data["nama"]) . "</td>";
    echo "<td>" . htmlspecialchars($data["aktual"]) . "</td>";
    echo "<td>" . htmlspecialchars($data["harapan"]) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>$lulus dari $total pengujian lulus</h3>";

?>