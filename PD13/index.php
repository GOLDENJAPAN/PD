<?php
require_once "koneksi.php";

$sql = "SELECT id, nim, nama, jurusan
        FROM mahasiswa
        ORDER BY nama";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

function aman($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>

    <p><a href="tambah.php">Tambah Mahasiswa</a></p>

    <?php if (isset($_GET["pesan"])): ?>
        <p>
            <?php
            if ($_GET["pesan"] === "tambah") {
                echo "Data berhasil ditambahkan.";
            } elseif ($_GET["pesan"] === "ubah") {
                echo "Data berhasil diubah.";
            } elseif ($_GET["pesan"] === "hapus") {
                echo "Data berhasil dihapus.";
            }
            ?>
        </p>
    <?php endif; ?>

    <?php if ($jumlah === 0): ?>
        <p>Belum ada data mahasiswa.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No.</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($m = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= aman($m["nim"]) ?></td>
                    <td><?= aman($m["nama"]) ?></td>
                    <td><?= aman($m["jurusan"]) ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $m["id"] ?>">Edit</a>

                        <form action="hapus.php" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id"
                                   value="<?= (int) $m["id"] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>
</html>