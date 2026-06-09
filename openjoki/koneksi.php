<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "deltaforce_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$conn = $koneksi;

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

function redirect($page) {
    header("Location: $page");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['id_user']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('dashboard_user.php');
    }
}
?>
