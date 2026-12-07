<?php
require_once "koneksi.php";
session_start();

// ambil input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// if ($username === '' || $password === '') {
//    $_SESSION['login_error'] = "Username dan password wajib diisi.";
//    header("Location: login.php");
//    exit;
// }

// cari user berdasarkan username
$query = "SELECT id, username, nama_lengkap, password FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// verifikasi password (pesan eror sengaja dibuat umum)
if ($user && password_verify($password, $user['password'])) {

    // cegah session fixation
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: data.php");
    exit;
}

//session : mengenerate session baru untuk menyimpan pesan error,
//session akan selalu disimpan selama belum didestroy,
?>