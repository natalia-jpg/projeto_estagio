<?php
session_start();

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] != 1) {
    echo "<script>alert('Acesso permitido somente para administradores!');</script>";
    echo "<script>location.href='index.php';</script>";
    exit;
}
?>
