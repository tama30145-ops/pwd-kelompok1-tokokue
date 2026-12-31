<?php 
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

<<<<<<< Updated upstream
echo $_SESSION["user_id"];
?>
=======
function cek_role(array $roles) {
    $role_user = $_SESSION['role'] ?? '';
    if (!in_array($role_user, $roles, true)) {
        header("Location: dashboard.php?error=akses_ditolak");
        exit;
    }
}
?>
>>>>>>> Stashed changes
