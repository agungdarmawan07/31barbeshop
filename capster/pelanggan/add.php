<?php
require_once '../../config/config.php';
$title = "Pelanggan";

// Ambil data produk dari tabel tb_produk
$queryProduk = "SELECT * FROM `tb_produk`";
$resultProduk = mysqli_query($koneksi, $queryProduk);

// Buffering hasil query ke dalam array
$produkList = [];
while ($row = mysqli_fetch_assoc($resultProduk)) {
    $produkList[] = $row;
}

// Membuat array produk dengan harga
$produkHarga = [];
foreach ($produkList as $row) {
    $produkHarga[$row['nama_produk']] = $row['harga'];
}

if (isset($_POST['submit'])) {
    $nama_pelanggan = htmlspecialchars($_POST['nama']);
    $nohp = htmlspecialchars($_POST['nohp']);
    $tipe = htmlspecialchars($_POST['tipe']);
    $produk = htmlspecialchars($_POST['produk']);
    $biaya = htmlspecialchars($_POST['biaya']);
    $capster = $account['username'];
    $tanggal = htmlspecialchars($_POST['tanggal']);

    $query  = "INSERT INTO `tb_pelanggan`(`nama`, `nohp`, `tipe`, `produk`, `biaya`, `capster`, `tanggal`) 
               VALUES ('$nama_pelanggan','$nohp','$tipe','$produk','$biaya','$capster','$tanggal')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Ditambahkan');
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
    <script>
        // JavaScript untuk menangani perubahan produk dan otomatis mengupdate harga
        function updateHarga() {
            var produk = document.getElementById('produk').value;
            var harga = document.getElementById('harga');

            // Cek apakah produk ada dalam array produkHarga
            var hargaProduk = produkHarga[produk] || 0;
            harga.value = hargaProduk;
        }

        // Produk dan harga yang diambil dari PHP
        var produkHarga = <?php echo json_encode($produkHarga); ?>;
    </script>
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
                                        Tambah Data <?= $title ?>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="location.href='<?= $base_url ?>admin/pelanggan'">Kembali</button>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="form-group row">
                                            <label for="nama" class="col-sm-2 col-form-label">Nama Pelanggan</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="nama" id="nama" autocomplete="off" placeholder="Masukan Nama Pelanggan" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nohp" class="col-sm-2 col-form-label">NOHP</label>
                                            <div class="col-sm-10">
                                                <input type="number" class="form-control" name="nohp" id="nohp" autocomplete="off" placeholder="Masukan NOHP" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tipe" class="col-sm-2 col-form-label">Tipe</label>
                                            <div class="col-sm-10">
                                                <select name="tipe" id="tipe" class="form-control" required>
                                                    <option value="">-- Pilih Tipe --</option>
                                                    <?php
                                                        $tipeList = array_map(function($row) {
                                                            return strtolower($row['tipe']);
                                                        }, $produkList);
                                                        $tipeUnik = array_unique($tipeList);
                                                        foreach ($tipeUnik as $tipe): ?>
                                                            <option value="<?= $tipe ?>"><?= ucfirst($tipe) ?></option>
                                                        <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="produk" class="col-sm-2 col-form-label">Produk</label>
                                            <div class="col-sm-10">
                                                <select name="produk" id="produk" class="form-control" required onchange="updateHarga()">
                                                    <option value="">-- Pilih Produk --</option>
                                                    <?php foreach ($produkList as $row): ?>
                                                        <option value="<?= $row['nama_produk'] ?>"><?= $row['nama_produk'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biaya" class="col-sm-2 col-form-label">Biaya</label>
                                            <div class="col-sm-10">
                                                <input type="text" id="harga" class="form-control" name="biaya" placeholder="Harga otomatis" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                                            <div class="col-sm-10">
                                                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" name="submit" class="btn btn-primary btn-sm">Tambah</button>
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
