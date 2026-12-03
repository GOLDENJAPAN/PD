<?php
require_once "koneksi.php";

$errors = [];
$nim = "";
$nama = "";
$jurusan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = trim($_POST["nim"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $jurusan = trim($_POST["jurusan"] ?? "");

    if ($nim === "" || mb_strlen($nim) > 12) {
        $errors[] = "NIM wajib diisi dan maksimal 12 karakter.";
    }

    if ($nama === "" || mb_strlen($nama) > 50) {
        $errors[] = "Nama wajib diisi dan maksimal 50 karakter.";
    }

    if ($jurusan === "" || mb_strlen($jurusan) > 30) {
        $errors[] = "Jurusan wajib diisi dan maksimal 30 karakter.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO mahasiswa (nim, nama, jurusan)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $jurusan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}

function aman($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <?php foreach ($errors as $error): ?>
        <p><?= aman($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <label>NIM:</label><br>
        <input type="text" name="nim" maxlength="12"
               value="<?= aman($nim) ?>" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" maxlength="50"
               value="<?= aman($nama) ?>" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" maxlength="30"
               value="<?= aman($jurusan) ?>" required><br><br>

        <button type="submit">Simpan</button>
    </form>

    <p><a href="index.php">Kembali</a></p>
</body>
</html>