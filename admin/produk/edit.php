<?php
require_once '../../config/config.php';
$title = "Produk";

$id = $_GET['id'];  // Mendapatkan ID produk yang akan diedit
$res = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM `tb_produk` WHERE `id` = '$id'"));

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nama_produk = htmlspecialchars($_POST['nama_produk']);
    $harga = htmlspecialchars($_POST['harga']);
    $tipe = htmlspecialchars($_POST['tipe']);
    $jumlah = ($tipe === 'pangkas') ? null : htmlspecialchars($_POST['jumlah']);

    // Cek jika ada perubahan gambar
    if ($_FILES['gambar']['error'] == 0) {
        // Proses upload gambar baru
        $fileName = $_FILES['gambar']['name'];
        $fileTmp = $_FILES['gambar']['tmp_name'];
        $fileSize = $_FILES['gambar']['size'];
        $fileError = $_FILES['gambar']['error'];

        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileError === 0) {
            if (in_array($fileExtension, $allowedExtensions)) {
                if ($fileSize <= 2 * 1024 * 1024) {
                    $newFileName = $nama_produk . '.' . $fileExtension;
                    $uploadPath = "../../assets/img/" . $newFileName;
                    if (move_uploaded_file($fileTmp, $uploadPath)) {
                        // Jika upload gambar berhasil, update gambar di database
                        $gambar = $newFileName;
                    } else {
                        echo "<script>alert('Gagal mengunggah gambar.')</script>";
                    }
                } else {
                    echo "<script>alert('Ukuran file gambar terlalu besar. Maksimal 2MB.')</script>";
                }
            } else {
                echo "<script>alert('Hanya file gambar (JPG, JPEG, PNG) yang diperbolehkan.')</script>";
            }
        }
    } else {
        // Jika tidak ada gambar yang diunggah, gunakan gambar lama
        $gambar = $res['gambar'];
    }

    // Query untuk update data produk
    $query = "UPDATE `tb_produk` SET `nama_produk`='$nama_produk', `harga`='$harga', `jumlah`=" . ($jumlah !== null ? "'$jumlah'" : "NULL") . ", `tipe`='$tipe' WHERE `id`='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diperbarui');
                window.location.href = './';
            </script>
        ";
    } else {
        echo ("Error : " . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../../partikels/head.php' ?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once '../../partikels/sidebar.php' ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once '../../partikels/navbar.php' ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">

                            <!-- Basic Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                        Edit Data <?= $title ?>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="location.href='<?= $base_url ?>admin/produk'">Kembali</button>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="form-group row">
                                            <label for="nama_produk" class="col-sm-2 col-form-label">Nama Produk</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="nama_produk" id="nama_produk" autocomplete="off" placeholder="Masukan Nama Produk" value="<?= $res['nama_produk'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="harga" class="col-sm-2 col-form-label">Harga</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="harga" id="harga" autocomplete="off" placeholder="Masukan Harga" value="<?= $res['harga'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tipe" class="col-sm-2 col-form-label">Tipe Produk</label>
                                            <div class="col-sm-10">
                                                <select class="form-control" name="tipe" id="tipe" required onchange="toggleJumlahInput()">
                                                    <option value="">Pilih Tipe Produk</option>
                                                    <option value="pangkas">Pangkas</option>
                                                    <option value="product">Product</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="jumlahInput">
                                            <label for="jumlah" class="col-sm-2 col-form-label">Jumlah</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="jumlah" id="jumlah" autocomplete="off" placeholder="Masukan Jumlah">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="gambar" class="col-sm-2 col-form-label">Gambar Produk</label>
                                            <div class="col-sm-10">
                                                <input type="file" class="form-control" name="gambar" id="gambar">
                                                <?php if ($res['gambar']) { ?>
                                                    <img src="../../assets/img/<?= $res['gambar'] ?>" alt="Product Image" width="100">
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" name="submit" class="btn btn-info btn-sm">Ubah</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once '../../partikels/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php require_once '../../partikels/javascript.php' ?>
    <script>
        function toggleJumlahInput() {
            const tipe = document.getElementById('tipe').value;
            const jumlahInput = document.getElementById('jumlahInput');

            if (tipe === 'pangkas') {
                jumlahInput.style.display = 'none'; // Sembunyikan input jumlah
            } else {
                jumlahInput.style.display = 'flex'; // Tampilkan input jumlah
            }
        }

        // Panggil fungsi saat halaman dimuat untuk memastikan input jumlah sesuai
        document.addEventListener('DOMContentLoaded', toggleJumlahInput);
    </script>

</body>

</html>
