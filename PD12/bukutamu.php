<?php
// =====================================
// CODE 4: BUKU TAMU
// =====================================

$file = __DIR__ . "/bukutamu.txt";

$nama = "";
$pesan = "";
$errors = [];
$berhasil = false;

// Memproses form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    // Validasi nama
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    } elseif (strlen($nama) > 100) {
        $errors[] = "Nama maksimal 100 byte.";
    }

    // Validasi pesan
    if ($pesan === "") {
        $errors[] = "Pesan wajib diisi.";
    } elseif (strlen($pesan) > 1000) {
        $errors[] = "Pesan maksimal 1000 byte.";
    }

    if (empty($errors)) {

        // Membersihkan pemisah dan baris baru
        $namaAman = str_replace(
            ["|", "\r", "\n"],
            " ",
            $nama
        );

        $pesanAman = str_replace(
            ["|", "\r", "\n"],
            " ",
            $pesan
        );

        // Membuat satu baris data
        $baris = date("d/m/Y H:i")
            . "|" . $namaAman
            . "|" . $pesanAman
            . PHP_EOL;

        // Menambahkan data ke file
        $f = fopen($file, "a");

        if ($f === false) {
            $errors[] = "Pesan gagal disimpan.";
        } else {
            fwrite($f, $baris);
            fclose($f);

            $berhasil = true;

            $nama = "";
            $pesan = "";
        }
    }
}

// Membaca data buku tamu
$entri = [];

if (file_exists($file)) {

    $f = fopen($file, "r");

    if ($f === false) {
        exit("Gagal membaca buku tamu.");
    }

    while (($baris = fgets($f)) !== false) {

        $bagian = explode("|", trim($baris), 3);

        if (count($bagian) === 3) {
            $entri[] = $bagian;
        }
    }

    fclose($f);
}

// Pesan terbaru ditampilkan di atas
$entri = array_reverse($entri);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buku Tamu</title>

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

        .pesan {
            background-color: #f4f4f4;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .error {
            color: red;
        }

        .berhasil {
            color: green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Buku Tamu</h2>

    <?php if ($berhasil): ?>
        <p class="berhasil">Pesan berhasil disimpan!</p>
    <?php endif; ?>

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

        <label for="nama">Nama:</label>

        <input
            type="text"
            id="nama"
            name="nama"
            value="<?= htmlspecialchars($nama) ?>"
            required
        >

        <label for="pesan">Pesan:</label>

        <textarea
            id="pesan"
            name="pesan"
            rows="4"
            required
        ><?= htmlspecialchars($pesan) ?></textarea>

        <button type="submit">Kirim Pesan</button>

    </form>

    <hr>

    <h3>Daftar Pesan</h3>

    <?php if (empty($entri)): ?>

        <p>Belum ada pesan.</p>

    <?php else: ?>

        <?php foreach ($entri as $e): ?>

            <div class="pesan">

                <strong>
                    <?= htmlspecialchars($e[1]) ?>
                </strong>

                <small>
                    <?= htmlspecialchars($e[0]) ?>
                </small>

                <p>
                    <?= htmlspecialchars($e[2]) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>