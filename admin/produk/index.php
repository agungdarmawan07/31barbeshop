<?php
require_once '../../config/config.php';
$title = "Produk";

// Ambil data dari tabel tb_produk
$data_produk = mysqli_query($koneksi, "SELECT * FROM `tb_produk`");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../../partikels/head.php'; ?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once '../../partikels/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once '../../partikels/navbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= htmlspecialchars($title) ?></h1>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">

                            <!-- Basic Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                        List Data <?= htmlspecialchars($title) ?>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="location.href='<?= $base_url ?>admin/produk/add.php'">Tambah Data</button>
                                    </h6>
                                </div>
                                <div class="card-body table-responsive">
                                    <table id="example" class="table table-striped table-sm" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Tipe</th>
                                                <th>Gambar</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; ?>
                                            <?php while ($data = mysqli_fetch_assoc($data_produk)) : ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= htmlspecialchars($data['nama_produk']); ?></td>
                                                    <td><?= htmlspecialchars($data['tipe']); ?></td>
                                                    <td>
                                                        <?php 
                                                        $imagePath = $base_url . "assets/img/" . htmlspecialchars($data['nama_produk']) . ".jpg";
                                                        if (file_exists("../../assets/img/" . $data['nama_produk'] . ".jpg")) : ?>
                                                            <img src="<?= $imagePath; ?>" alt="Gambar Produk" style="width: 30px; height: auto;">
                                                        <?php else : ?>
                                                            <span class="text-muted">Tidak ada gambar</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= number_format($data['harga'], 2, ',', '.'); ?></td>
                                                    <td><?= htmlspecialchars($data['jumlah']); ?></td>
                                                    <td>
                                                        <a href="<?= $base_url ?>admin/produk/edit.php?id=<?= $data['id'] ?>" class="btn btn-success btn-sm">Edit</a>
                                                        <a href="<?= $base_url ?>admin/produk/delete.php?id=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once '../../partikels/footer.php'; ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php require_once '../../partikels/javascript.php'; ?>

</body>

</html>
