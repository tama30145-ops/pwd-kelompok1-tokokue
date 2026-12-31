<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['login'])) {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

<<<<<<< Updated upstream
$query  = "SELECT id_user, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt   = mysqli_prepare($koneksi, $query);
=======
$query = "SELECT id_user, username, password, nama_lengkap , role
          FROM `user`
          WHERE username = ?";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($koneksi));
}

>>>>>>> Stashed changes
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {

    session_regenerate_id(true);

<<<<<<< Updated upstream
    $_SESSION['user_id']        = $user['id_user'];
    $_SESSION['username']       = $user['username'];
    $_SESSION['nama_lengkap']   = $user['nama_lengkap'];

    header("Location: data.php");
=======
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];
    
    header("Location: dashboard.php");
>>>>>>> Stashed changes
    exit;
}

$_SESSION['login_error']    ="Username atau password salah.";
header("Location: login.php");
exit;
?>