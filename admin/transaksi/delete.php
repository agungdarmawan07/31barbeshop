<?php
require_once '../../config/config.php';
$title = "Transaksi";

$id = $_GET['id'];
$query  = "DELETE FROM `tb_transaksi` WHERE `id` = '$id'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "
        <script>
            alert('Data Berhasil Dihapuskan');
            window.location.href = './';
        </script>
    ";
} else {
    echo ("Erorr : " . mysqli_error($koneksi));
}

mysqli_close($koneksi);
