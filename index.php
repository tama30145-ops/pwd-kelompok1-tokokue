<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>