<?php
$nama = "";
$menu = "";
$pedas = "";
$topping = [];
$errors = [];
$pesananDikirim = false;

function bersihkan($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form
    $nama = bersihkan($_POST['nama'] ?? "");
    $menu = bersihkan($_POST['menu'] ?? "");
    $pedas = bersihkan($_POST['pedas'] ?? "");
    $topping = $_POST['topping'] ?? [];

    // Validasi nama
    if (empty($nama)) {
        $errors[] = "Nama pemesan wajib diisi.";
    }

    // Validasi pilihan menu
    $daftarMenu = ["Nasi Goreng", "Mie Ayam", "Bakso"];

    if (!in_array($menu, $daftarMenu)) {
        $errors[] = "Silakan pilih menu yang tersedia.";
    }

    // Validasi tingkat pedas
    $daftarPedas = ["Tidak Pedas", "Sedang", "Pedas"];

    if (!in_array($pedas, $daftarPedas)) {
        $errors[] = "Silakan pilih tingkat pedas.";
    }

    // Validasi topping
    $daftarTopping = ["Telur", "Sosis", "Keju"];

    if (!is_array($topping)) {
        $topping = [];
    }

    foreach ($topping as $item) {
        if (!in_array($item, $daftarTopping)) {
            $errors[] = "Pilihan topping tidak valid.";
            break;
        }
    }

    // Jika tidak ada error
    if (empty($errors)) {
        $pesananDikirim = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        .pilihan {
            margin-top: 8px;
        }

        .pilihan label {
            display: inline-block;
            font-weight: normal;
            margin: 5px 10px 5px 0;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        .hasil {
            background-color: #e8f5e9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }

        .error {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Form Pemesanan Makanan</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post">

        <!-- Nama Pemesan -->
        <label for="nama">Nama Pemesan:</label>
        <input
            type="text"
            id="nama"
            name="nama"
            value="<?= $nama ?>"
            placeholder="Masukkan nama"
        >

        <!-- Pilihan Menu -->
        <label for="menu">Pilihan Menu:</label>
        <select id="menu" name="menu">
            <option value="">-- Pilih Menu --</option>

            <option value="Nasi Goreng"
                <?= $menu === "Nasi Goreng" ? "selected" : "" ?>>
                Nasi Goreng
            </option>

            <option value="Mie Ayam"
                <?= $menu === "Mie Ayam" ? "selected" : "" ?>>
                Mie Ayam
            </option>

            <option value="Bakso"
                <?= $menu === "Bakso" ? "selected" : "" ?>>
                Bakso
            </option>
        </select>

        <!-- Tingkat Pedas -->
        <label>Tingkat Pedas:</label>

        <div class="pilihan">
            <label>
                <input type="radio" name="pedas"
                    value="Tidak Pedas"
                    <?= $pedas === "Tidak Pedas" ? "checked" : "" ?>>
                Tidak Pedas
            </label>

            <label>
                <input type="radio" name="pedas"
                    value="Sedang"
                    <?= $pedas === "Sedang" ? "checked" : "" ?>>
                Sedang
            </label>

            <label>
                <input type="radio" name="pedas"
                    value="Pedas"
                    <?= $pedas === "Pedas" ? "checked" : "" ?>>
                Pedas
            </label>
        </div>

        <!-- Pilihan Topping -->
        <label>Topping:</label>

        <div class="pilihan">
            <label>
                <input type="checkbox" name="topping[]"
                    value="Telur"
                    <?= in_array("Telur", $topping) ? "checked" : "" ?>>
                Telur
            </label>

            <label>
                <input type="checkbox" name="topping[]"
                    value="Sosis"
                    <?= in_array("Sosis", $topping) ? "checked" : "" ?>>
                Sosis
            </label>

            <label>
                <input type="checkbox" name="topping[]"
                    value="Keju"
                    <?= in_array("Keju", $topping) ? "checked" : "" ?>>
                Keju
            </label>
        </div>

        <button type="submit">Pesan Sekarang</button>

    </form>

    <!-- Ringkasan Pesanan -->
    <?php if ($pesananDikirim): ?>

        <div class="hasil">
            <h3>Ringkasan Pesanan</h3>

            <p>
                Nama Pemesan:
                <?= $nama ?>
            </p>

            <p>
                Menu:
                <?= $menu ?>
            </p>

            <p>
                Tingkat Pedas:
                <?= $pedas ?>
            </p>

            <p>
                Topping:
                <?= !empty($topping)
                    ? bersihkan(implode(", ", $topping))
                    : "-" ?>
            </p>

            <p><strong>Pesanan berhasil dikirim!</strong></p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>