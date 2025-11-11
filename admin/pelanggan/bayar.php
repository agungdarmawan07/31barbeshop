<?php
require_once '../../config/config.php';

// Ambil ID pelanggan dari URL
$id_pelanggan = $_GET['id'];

// Ambil data pelanggan berdasarkan ID
$data_pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan WHERE id = $id_pelanggan");
$pelanggan = mysqli_fetch_assoc($data_pelanggan);

// Tanggal hari ini
$tanggal = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $nohp = htmlspecialchars($_POST['nohp']);
    $tipe = htmlspecialchars($_POST['tipe']);
    $produk = htmlspecialchars($_POST['produk']);
    $capster = htmlspecialchars($_POST['capster']);
    $tipe_pembayaran = $_POST['tipe_pembayaran'];
    $biaya = htmlspecialchars($_POST['biaya']);
    
    // Simpan data transaksi ke database
    $query = "INSERT INTO tb_transaksi (nama, nohp, tipe, produk, capster, tipe_pembayaran, biaya, tanggal) VALUES ('$nama', '$nohp', '$tipe', '$produk', '$capster', '$tipe_pembayaran', '$biaya', '$tanggal')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Transaksi berhasil!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../../partikels/head.php'; ?>
    <title>Bayar</title>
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
                        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
                    </div>

                    <div class="row">

                        <div class="col-lg-12">

                            <!-- Basic Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                        Pembayaran
                                        <button type="button" class="btn btn-warning btn-sm" onclick="location.href='<?= $base_url ?>admin/pelanggan'">Kembali</button>
                                    </h6>
                                </div>
                                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" value="<?= $pelanggan['nama'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>NOHP</label>
                            <input type="text" class="form-control" name="nohp" value="<?= $pelanggan['nohp'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Tipe</label>
                            <input type="text" class="form-control" name="tipe" value="<?= $pelanggan['tipe'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Produk</label>
                            <input type="text" class="form-control" name="produk" value="<?= $pelanggan['produk'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Capster</label>
                            <input type="text" class="form-control" name="capster" value="<?= $pelanggan['capster'] ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Biaya</label>
                            <input type="text" class="form-control" name="biaya" value="<?= $pelanggan['biaya'] ?>" readonly>
                        </div>
                        <div class="form-group">
                        <label>Tipe Pembayaran</label>
                        <select class="form-control" name="tipe_pembayaran" id="tipe_pembayaran" required onchange="showPaymentDetails()">
                            <option value="">Pilih Tipe Pembayaran</option>
                            <option value="Cash">Cash</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>

                    <div id="paymentDetails" style="display: none;">
                        <div id="qrisDetails" style="display: none;">
                            <label>QRIS Barcode</label>
                            <img src="<?= $base_url ?>assets/img/qris.jpg" alt="QRIS Barcode" id="qrisBarcode" />
                            <!-- Anda bisa menambahkan input untuk meng-upload barcode atau lainnya -->
                        </div>
                        <div id="transferDetails" style="display: none;">
                        <label>Nomor Rekening</label>
                        <ul id="nomorRekeningList" style="list-style-type: none; padding: 0;">
                            <li>
                                <img src="<?= $base_url ?>assets/img/bri.jpeg" alt="Logo BRI" style="width: 30px; height: auto;">
                                <strong>BRI</strong> <span>123-456-7890</span>
                            </li>
                            <li>
                                <img src="<?= $base_url ?>assets/img/dana.jpeg" alt="Logo DANA" style="width: 30px; height: auto;">
                                <strong>DANA</strong> <span>081234567777</span>
                            </li>
                            <li>
                                <img src="<?= $base_url ?>assets/img/bsi.png" alt="Logo BSI" style="width: 30px; height: auto;">
                                <strong>BSI</strong> <span>123-4444-8890</span>
                            </li>
                            <li>
                                <img src="<?= $base_url ?>assets/img/bca.png" style="width: 30px; height: auto;">
                                <strong>BCA</strong> <span>123-456-0000</span>
                            </li>
                        </ul>
                        </ul>
                        <style>
                            #nomorRekeningList {
                                background-color: #fff;
                                border-radius: 8px;
                                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                                padding: 20px;
                                list-style-type: none;
                            }

                            #nomorRekeningList li {
                                margin: 15px 0;
                                padding: 10px;
                                border: 1px solid #e0e0e0;
                                border-radius: 5px;
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                transition: background-color 0.3s, transform 0.3s;
                            }

                            #nomorRekeningList li:hover {
                                background-color: #f0f0f0;
                                transform: scale(1.02);
                            }
                            img {
                                height: auto;
                                margin-right: 10px; /* Space between logo and text */
                            }
                        </style>
                    </div>
                    </div>

                    <script>
                    function showPaymentDetails() {
                        var tipePembayaran = document.getElementById("tipe_pembayaran").value;
                        var paymentDetails = document.getElementById("paymentDetails");
                        var qrisDetails = document.getElementById("qrisDetails");
                        var transferDetails = document.getElementById("transferDetails");

                        // Tampilkan elemen detail pembayaran yang sesuai
                        if (tipePembayaran === "QRIS") {
                            paymentDetails.style.display = "block";
                            qrisDetails.style.display = "block";
                            transferDetails.style.display = "none";
                        } else if (tipePembayaran === "Transfer") {
                            paymentDetails.style.display = "block";
                            qrisDetails.style.display = "none";
                            transferDetails.style.display = "block";
                        } else {
                            paymentDetails.style.display = "none";
                            qrisDetails.style.display = "none";
                            transferDetails.style.display = "none";
                        }
                    }
                    </script>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="text" class="form-control" name="tanggal" value="<?= $tanggal ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">Proses Pembayaran</button>
                    </form>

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