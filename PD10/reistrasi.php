<?php
$errors = [];
$sukses = false;

$nama = "";
$email = "";
$hp = "";
$umur = "";
$sosmed = "";
$bahasa = [];
$semester = "";
$tema = "";
$setuju = false;

$daftarBahasa = ["PHP", "Python", "Java", "JavaScript", "C++"];
$daftarSemester = ["1", "2", "3", "4", "5", "6", "7", "8"];
$daftarTema = ["Web Development", "Mobile App", "Artificial Intelligence", "Cyber Security"];

function aman($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function err($errors, $field) {
    if (isset($errors[$field])) {
        return '<small style="color:red;">' . aman($errors[$field]) . '</small>';
    }
    return "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $hp = trim($_POST["hp"] ?? "");
    $umur = trim($_POST["umur"] ?? "");
    $sosmed = trim($_POST["sosmed"] ?? "");
    $bahasa = $_POST["bahasa"] ?? [];
    $semester = $_POST["semester"] ?? "";
    $tema = $_POST["tema"] ?? "";
    $setuju = isset($_POST["setuju"]);

    // Nama: wajib, 3-50 karakter
    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors["nama"] = "Nama harus 3-50 karakter.";
    }

    // Email: wajib dan format valid
    if ($email === "") {
        $errors["email"] = "Email wajib diisi.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors["email"] = "Format email tidak valid.";
    }

    // Nomor HP: harus diawali 08, lalu 8-11 angka
    $opsiHP = [
        "options" => [
            "regexp" => "/^08[0-9]{8,11}$/"
        ]
    ];

    if (filter_var($hp, FILTER_VALIDATE_REGEXP, $opsiHP) === false) {
        $errors["hp"] = "Nomor HP harus diawali 08 dan berisi 10-13 angka.";
    }

    // Umur: bilangan bulat 17-60
    $opsiUmur = [
        "options" => [
            "min_range" => 17,
            "max_range" => 60
        ]
    ];

    if (filter_var($umur, FILTER_VALIDATE_INT, $opsiUmur) === false) {
        $errors["umur"] = "Umur harus berupa angka bulat 17-60.";
    }

    // URL media sosial: wajib dan valid
    if ($sosmed === "") {
        $errors["sosmed"] = "URL profil media sosial wajib diisi.";
    } elseif (filter_var($sosmed, FILTER_VALIDATE_URL) === false) {
        $errors["sosmed"] = "URL tidak valid. Contoh: https://github.com/username";
    } elseif (!in_array(parse_url($sosmed, PHP_URL_SCHEME), ["http", "https"], true)) {
        $errors["sosmed"] = "URL harus menggunakan http atau https.";
    }

    // Checkbox bahasa pemrograman: harus dari daftar
    if (!is_array($bahasa) || count($bahasa) === 0) {
        $errors["bahasa"] = "Pilih minimal satu bahasa pemrograman.";
        $bahasa = [];
    } else {
        foreach ($bahasa as $item) {
            if (!in_array($item, $daftarBahasa, true)) {
                $errors["bahasa"] = "Pilihan bahasa pemrograman tidak valid.";
                break;
            }
        }
    }

    // Semester: whitelist
    if (!in_array($semester, $daftarSemester, true)) {
        $errors["semester"] = "Pilih semester yang tersedia.";
    }

    // Tema lomba: whitelist
    if (!in_array($tema, $daftarTema, true)) {
        $errors["tema"] = "Pilih tema lomba.";
    }

    // Persetujuan
    if (!$setuju) {
        $errors["setuju"] = "Anda harus menyetujui ketentuan.";
    }

    $sukses = empty($errors);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Lomba Coding</title>
</head>
<body>
    <h1>Form Registrasi Lomba Coding</h1>

    <?php if ($sukses): ?>
        <h2 style="color:green;">Registrasi berhasil!</h2>
        <p>Terima kasih, <?= aman($nama) ?>. Data berhasil divalidasi.</p>
    <?php endif; ?>

    <form method="POST" action="" novalidate>
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= aman($nama) ?>">
        <?= err($errors, "nama") ?>
        <br><br>

        <label>Email:</label><br>
        <input type="text" name="email" value="<?= aman($email) ?>">
        <?= err($errors, "email") ?>
        <br><br>

        <label>Nomor HP:</label><br>
        <input type="text" name="hp" value="<?= aman($hp) ?>">
        <?= err($errors, "hp") ?>
        <br><br>

        <label>Umur:</label><br>
        <input type="text" name="umur" value="<?= aman($umur) ?>">
        <?= err($errors, "umur") ?>
        <br><br>

        <label>URL Profil Media Sosial:</label><br>
        <input type="text" name="sosmed" value="<?= aman($sosmed) ?>">
        <?= err($errors, "sosmed") ?>
        <br><br>

        <label>Bahasa Pemrograman:</label><br>
        <?php foreach ($daftarBahasa as $item): ?>
            <label>
                <input type="checkbox" name="bahasa[]"
                       value="<?= aman($item) ?>"
                       <?= in_array($item, $bahasa, true) ? "checked" : "" ?>>
                <?= aman($item) ?>
            </label><br>
        <?php endforeach; ?>
        <?= err($errors, "bahasa") ?>
        <br>

        <label>Semester:</label><br>
        <select name="semester">
            <option value="">-- Pilih Semester --</option>
            <?php foreach ($daftarSemester as $item): ?>
                <option value="<?= aman($item) ?>"
                    <?= $semester === $item ? "selected" : "" ?>>
                    Semester <?= aman($item) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= err($errors, "semester") ?>
        <br><br>

        <label>Tema Lomba:</label><br>
        <?php foreach ($daftarTema as $item): ?>
            <label>
                <input type="radio" name="tema"
                       value="<?= aman($item) ?>"
                       <?= $tema === $item ? "checked" : "" ?>>
                <?= aman($item) ?>
            </label><br>
        <?php endforeach; ?>
        <?= err($errors, "tema") ?>
        <br>

        <label>
            <input type="checkbox" name="setuju" value="1"
                   <?= $setuju ? "checked" : "" ?>>
            Saya menyetujui ketentuan lomba.
        </label>
        <?= err($errors, "setuju") ?>
        <br><br>

        <button type="submit">Daftar</button>
    </form>
</body>
</html>