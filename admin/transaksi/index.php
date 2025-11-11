<?php
require_once '../../config/config.php';
$title = "Transaksi";

$result_transaksi = mysqli_query($koneksi, "SELECT * FROM `tb_transaksi`");
if ($result_transaksi && mysqli_num_rows($result_transaksi) > 0) {
    while ($row = mysqli_fetch_assoc($result_transaksi)) {
        // Data transaksi
        $transaksi_id = $row['id'];
        $deskripsi = $row['produk'];
        $kategori = 'Pendapatan Pada '.$row['tanggal'];
        $jumlah = $row['biaya'];
        $tipe = 'Pemasukan';

        // Masukkan data ke tabel keuangan
        $query_insert = "INSERT INTO tb_keuangan (id, deskripsi, kategori, jumlah, tipe, tanggal)
                         VALUES ('$transaksi_id', '$deskripsi', '$kategori', '$jumlah', '$tipe', NOW())";
        $result_insert = mysqli_query($koneksi, $query_insert);
    }
}
$data_transaksi = mysqli_query($koneksi, "SELECT * FROM `tb_transaksi`");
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
                                        List Data <?= $title ?>
                                    </h6>
                                </div>
                                <div class="card-body table-responsive">
                                    <table id="example" class="table table-striped table-sm" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>NOHP</th>
                                                <th>Tipe</th>
                                                <th>Produk</th>
                                                <th>Biaya</th>
                                                <th>Capster</th>
                                                <th>Tipe Pembayaran</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; ?>
                                            <?php foreach ($data_transaksi as $data) : ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['nama'] ?></td>
                                                    <td><?= $data['nohp'] ?></td>
                                                    <td><?= $data['tipe'] ?></td>
                                                    <td><?= $data['produk'] ?></td>
                                                    <td><?= $data['biaya'] ?></td>
                                                    <td><?= $data['capster'] ?></td>
                                                    <td><?= $data['tipe_pembayaran'] ?></td>
                                                    <td><?= $data['tanggal'] ?></td>
                                                    <td>
                                                        <a href="<?= $base_url ?>admin/transaksi/delete.php?id=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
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
            <?php require_once '../../partikels/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php require_once '../../partikels/javascript.php' ?>

</body>

</html>