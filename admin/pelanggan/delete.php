<?php
require_once '../../config/config.php';
$title = "Pelanggan";

$id = $_GET['id'];
$query  = "DELETE FROM `tb_pelanggan` WHERE `id` = '$id'";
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
