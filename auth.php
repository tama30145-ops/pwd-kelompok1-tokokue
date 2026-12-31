<?php 
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

function cek_role(array $roles) {
    $role_user = $_SESSION['role'] ?? '';
    if (!in_array($role_user, $roles, true)) {
        header("Location: dashboard.php?error=akses_ditolak");
        exit;
    }
}

?>