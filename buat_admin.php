<?php
require_once "koneksi.php";

$username       ="admin";
$password       ="admin123";
$nama_lengkap   ="Administrator";
$role           ="admin";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO user (username, password, nama_Lengkap, role) Values (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $nama_lengkap, $role);

if (mysqli_stmt_execute($stmt)){
    echo "User '" . htmlspecialchars($username) . "' berhasil dibuat.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

?>