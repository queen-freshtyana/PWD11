<?php
require_once "koneksi.php";
// Mengambil ID anggota
$id = $_GET['id'];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$baris = mysqli_fetch_assoc($result);

if (!$baris) {
    die("Data anggota tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit data anggota</title>
</head>
<body>
    <h2>Edit data anggota</h2>
    <form action="proses_update.php" method="post">
        <input type="hidden" name="id"
        value="<?= htmlspecialchars($baris['id']); ?>"
        maxlength="100" required>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap"
        value="<?= htmlspecialchars($baris['nama_lengkap']); ?>"
        maxlength="100" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
        value="<?= htmlspecialchars($baris['email']); ?>"
        maxlength="100" required>
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp"
        value="<?= htmlspecialchars($baris['no_hp']); ?>"
        maxlength="15" required>
        <br><br>

        <label>Jenis Anggota</label><br>
        <select name="jenis_anggota" required>

            <option value="Mahasiswa"
                <?= $baris['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
                Mahasiswa
            </option>

            <option value="Dosen"
                <?= $baris['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
                Dosen
            </option>

            <option value="Tenaga kependidikan"
                <?= $baris['jenis_anggota'] == "Tenaga kependidikan" ? "selected" : ""; ?>>
                Tenaga kependidikan
            </option>
        </select>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" row="4" cols="40" 
            required><?= htmlspecialchars($baris['alamat']); ?>
        </textarea>
        <br><br>

        <button type="submit" name="update">
            Update data
        </button>

        <a href="data.php">Kembali</a>
    </form>
</body>
</html>