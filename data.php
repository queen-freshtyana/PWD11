<?php
// PWD pertemuan 11
session_start();
require_once "koneksi.php";
require_once "auth.php";

$versi_server = mysqli_get_server_info($koneksi);

$sql = "SELECT * from anggota";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows ($hasil);
echo "Jumlah data Anggota : ".$jumlah; 

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota Perpustakaan</title>
</head>
<body>
    <h2>Selamat Datang <?= $_SESSION['nama_lengkap']; ?></h2>
    <h2>Data Anggota Perpustakaan</h2>
    <table border="1" cellspacing="0">
        <tr>
            <th>Id</th>
            <th>No Anggota</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?> 
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
                <td><?php echo htmlspecialchars($baris["email"]); ?></td>
                <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
                <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
                <td>
                    <a href="edit_anggota.php?id=<?= $baris['id']; ?>">
                        Edit
                    </a>
                    <form action="hapus_anggota.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= $baris['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
    <?php } ?>
    </table>
    <?php mysqli_free_result($hasil);?>
    <br><button type="button" onclick="window.location.href='form_anggota.php'">Kembali</button><br><br>

    <form action="logout.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>
    <br><br>
</body>
</html>