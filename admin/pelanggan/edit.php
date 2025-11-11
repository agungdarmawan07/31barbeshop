<?php
require_once '../../config/config.php';
$title = "Pelanggan";

$id = $_GET['id'];
$res = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM `tb_pelanggan` WHERE `id` = '$id'"));

// Ambil data produk dari tabel tb_produk
$queryProduk = "SELECT * FROM `tb_produk`";
$resultProduk = mysqli_query($koneksi, $queryProduk);

if (isset($_POST['submit'])) {
    $nama_pelanggan = htmlspecialchars($_POST['nama']);
    $nohp = htmlspecialchars($_POST['nohp']);
    $tipe = htmlspecialchars($_POST['tipe']);
    $produk = htmlspecialchars($_POST['produk']);
    $biaya = htmlspecialchars($_POST['biaya']);
    $capster = htmlspecialchars($_POST['capster']);
    $tanggal = htmlspecialchars($_POST['tanggal']);

    $query  = "UPDATE `tb_pelanggan` SET `nama`='$nama_pelanggan',`nohp`='$nohp',`tipe`='$tipe',`produk`='$produk',`biaya`='$biaya',`capster`='$capster',`tanggal`='$tanggal' WHERE `id`='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diperbaharui');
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
                                        <button type="button" class="btn btn-warning btn-sm" onclick="location.href='<?= $base_url ?>admin/pelanggan'">Kembali</button>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="form-group row">
                                            <label for="nama" class="col-sm-2 col-form-label">Nama Pelanggan</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="nama" id="nama" autocomplete="off" placeholder="Masukan Nama Pelanggan" value="<?= $res['nama'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nohp" class="col-sm-2 col-form-label">NOHP</label>
                                            <div class="col-sm-10">
                                                <input type="number" class="form-control" name="nohp" id="nohp" autocomplete="off" placeholder="Masukan NOHP" value="<?= $res['nohp'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tipe" class="col-sm-2 col-form-label">Tipe</label>
                                            <div class="col-sm-10">
                                                <select name="tipe" id="tipe" class="form-control" required>
                                                    <option value="">-- Pilih Tipe --</option>
                                                    <?php while ($row = mysqli_fetch_assoc($resultProduk)) : ?>
                                                        <option value="<?= $row['tipe'] ?>" <?= $row['tipe'] == $res['tipe'] ? 'selected' : '' ?>>
                                                            <?= $row['tipe'] ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="produk" class="col-sm-2 col-form-label">Produk</label>
                                            <div class="col-sm-10">
                                                <select name="produk" id="produk" class="form-control" required>
                                                    <option value="">-- Pilih Produk --</option>
                                                    <?php
                                                    mysqli_data_seek($resultProduk, 0); // Reset result pointer
                                                    while ($row = mysqli_fetch_assoc($resultProduk)) : ?>
                                                        <option value="<?= $row['nama_produk'] ?>" <?= $row['nama_produk'] == $res['produk'] ? 'selected' : '' ?>>
                                                            <?= $row['nama_produk'] ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biaya" class="col-sm-2 col-form-label">Biaya</label>
                                            <div class="col-sm-10">
                                                <select name="biaya" id="biaya" class="form-control" required>
                                                    <option value="">-- Pilih Biaya --</option>
                                                    <?php
                                                    mysqli_data_seek($resultProduk, 0); // Reset result pointer
                                                    while ($row = mysqli_fetch_assoc($resultProduk)) : ?>
                                                        <option value="<?= $row['harga'] ?>" <?= $row['harga'] == $res['biaya'] ? 'selected' : '' ?>>
                                                            <?= number_format($row['harga'], 2, ',', '.') ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="capster" class="col-sm-2 col-form-label">Capster</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="capster" id="capster" autocomplete="off" placeholder="Masukan Nama Capster" value="<?= $res['capster'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                                            <div class="col-sm-10">
                                                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $res['tanggal'] ?>" required>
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

</body>

</html>
