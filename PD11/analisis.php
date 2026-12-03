<?php
// =====================================
// CODE 3: ANALISIS TEKS
// =====================================

$teks = "";
$mulai = "";
$panjang = "";
$errors = [];
$hasil = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Mengambil dan merapikan input
    $teks = trim($_POST["teks"] ?? "");
    $mulai = $_POST["mulai"] ?? "";
    $panjang = $_POST["panjang"] ?? "";

    // 2. Validasi teks
    if ($teks === "") {
        $errors[] = "Teks wajib diisi.";
    } elseif (mb_strlen($teks, "UTF-8") > 200) {
        $errors[] = "Teks maksimal 200 karakter.";
    }

    // 3. Validasi posisi awal
    $m = filter_var($mulai, FILTER_VALIDATE_INT);

    if ($m === false) {
        $errors[] = "Posisi awal harus berupa bilangan bulat.";
    }

    // 4. Validasi panjang potongan
    $p = filter_var($panjang, FILTER_VALIDATE_INT);

    if ($p === false || $p < 0) {
        $errors[] = "Panjang potongan harus berupa bilangan bulat positif atau nol.";
    }

    // 5. Jika tidak ada error, olah teks
    if (empty($errors)) {

        $hasil = [
            "Jumlah byte (strlen)" => strlen($teks),

            "Jumlah karakter (mb_strlen)" =>
                mb_strlen($teks, "UTF-8"),

            "Huruf besar (strtoupper)" =>
                strtoupper($teks),

            "Huruf kecil (strtolower)" =>
                strtolower($teks),

            "Potongan (substr)" =>
                substr($teks, $m, $p)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Teks</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .hasil {
            background-color: #e8f5e9;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Program Analisis Teks</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post">

        <label for="teks">Masukkan Teks:</label>
        <textarea
            id="teks"
            name="teks"
            rows="4"
            maxlength="200"
            required
        ><?= htmlspecialchars($teks) ?></textarea>

        <label for="mulai">Posisi Awal:</label>
        <input
            type="number"
            id="mulai"
            name="mulai"
            value="<?= htmlspecialchars($mulai) ?>"
            required
        >

        <label for="panjang">Panjang Potongan:</label>
        <input
            type="number"
            id="panjang"
            name="panjang"
            min="0"
            value="<?= htmlspecialchars($panjang) ?>"
            required
        >

        <button type="submit">Analisis Teks</button>

    </form>

    <?php if (!empty($hasil)): ?>

        <div class="hasil">

            <h3>Hasil Analisis</h3>

            <p>
                Teks:
                <?= htmlspecialchars($teks) ?>
            </p>

            <?php foreach ($hasil as $keterangan => $nilai): ?>

                <p>
                    <strong><?= htmlspecialchars($keterangan) ?>:</strong>
                    <?= htmlspecialchars((string) $nilai) ?>
                </p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>