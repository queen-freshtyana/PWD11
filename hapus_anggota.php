<?php
require_once "koneksi.php";
// Mengambil ID anggota
$id = $_POST['id'];

$query = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id); // i sebagai tipe data(i,s)

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die("Gagal menghpus data: ". mysqli_stmt_error($stmt));
}
?>