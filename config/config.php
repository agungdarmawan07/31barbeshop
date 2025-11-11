<?php
$base_url = "http://localhost/app_barbershop/";
error_reporting(0);

// default connection database
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "db_barbershop";

$koneksi = mysqli_connect($server, $user, $password, $nama_database);

if (!$koneksi) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

session_start();

if (!isset($_SESSION['login'])) {
} else {
    $id = $_SESSION['id'];
    $account = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM `tb_users` WHERE `user_id` = '$id'"));
}
