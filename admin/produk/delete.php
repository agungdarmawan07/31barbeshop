<?php
require_once '../../config/config.php';
$title = "Produk";

$id = $_GET['id'];

// Ambil nama file gambar (nama_produk) dari database berdasarkan ID
$querySelect = "SELECT `nama_produk` FROM `tb_produk` WHERE `id` = '$id'";
$resultSelect = mysqli_query($koneksi, $querySelect);

if ($resultSelect && mysqli_num_rows($resultSelect) > 0) {
    $data = mysqli_fetch_assoc($resultSelect);
    $fileName = $data['nama_produk']; // Gunakan nama file yang ada di database

    // Cek dan hapus file gambar dengan berbagai ekstensi
    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $filePath = "../../assets/img/" . $fileName . "." . $ext;
        if (file_exists($filePath)) {
            unlink($filePath); // Hapus file gambar
            break; // Berhenti jika file ditemukan dan dihapus
        }
    }

    // Hapus data dari database
    $queryDelete = "DELETE FROM `tb_produk` WHERE `id` = '$id'";
    $resultDelete = mysqli_query($koneksi, $queryDelete);

    if ($resultDelete) {
        echo "
            <script>
                alert('Data Berhasil Dihapuskan');
                window.location.href = './';
            </script>
        ";
    } else {
        echo ("Error : " . mysqli_error($koneksi));
    }
} else {
    echo "
        <script>
            alert('Data tidak ditemukan atau sudah dihapus.');
            window.location.href = './';
        </script>
    ";
}

mysqli_close($koneksi);
?>
