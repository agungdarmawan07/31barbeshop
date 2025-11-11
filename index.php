<?php
require_once 'config/config.php';
$title = "Dashboard";

if (!isset($_SESSION['login'])) {
    header('Location: ' . $base_url . 'auth/login.php');
    exit;
}

// Fetch products
$data_produk = mysqli_query($koneksi, "SELECT * FROM `tb_produk`");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once 'partikels/head.php' ?>
    <!-- Sertakan Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Aesthetic Style for Product Images Section */
        .product-images {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 30px;
        }

        .product-card {
            border: 2px solid #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            margin-right: 20px;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.1); /* Zoom effect added */
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2); /* Optional: Adds more shadow on hover */
        }

        .product-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .product-card h5 {
            padding: 10px;
            background-color: #f8f9fc;
            margin: 0;
            font-size: 16px;
        }

        .product-card p {
            padding: 5px;
            background-color: #f0f0f0;
            margin: 0;
            font-size: 14px;
        }

        /* Aesthetic Style for Scrolling Text */
        .marquee-container {
            background-color: #f8f9fc;
            padding: 10px;
            margin-top: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .marquee {
            white-space: nowrap;
            overflow: hidden;
            box-sizing: border-box;
        }

        .marquee span {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 30s linear infinite;
        }

        @keyframes marquee {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(-100%);
            }
        }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once 'partikels/sidebar.php' ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once 'partikels/navbar.php' ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>

                    <!-- Scrolling Text Section -->
<!--                     <div class="marquee-container">
                        <div class="marquee">
                            <span>Selamat datang di dashboard Capster! Dapatkan diskon menarik untuk layanan berikutnya! Jangan lewatkan kesempatan ini untuk meningkatkan penghasilan Anda.</span>
                        </div>
                    </div> -->

                    <!-- Content Row -->
                    <?php if ($account['role'] == 'Admin') : ?>
                        <div class="row">

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Capster</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $jumlahCapster = mysqli_query($koneksi, "SELECT * FROM `tb_users` WHERE `role` = 'Capster'");
                                                    ?>
                                                    <?= mysqli_num_rows($jumlahCapster) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Pelanggan</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $jumlahPelanggan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pelanggan");
                                                    $row = mysqli_fetch_assoc($jumlahPelanggan);
                                                    ?>
                                                    <?= $row['total']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Produk</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $jumlahProduk = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_produk");
                                                    $row = mysqli_fetch_assoc($jumlahProduk);
                                                    ?>
                                                    <?= $row['total']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Seluruh Pendapatan</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $sql = "SELECT SUM(biaya) AS total_biaya FROM tb_transaksi";
                                                    $result = mysqli_query($koneksi, $sql);
                                                    if ($result) {
                                                        // Mengambil data hasil query
                                                        $row = mysqli_fetch_assoc($result);
                                                        $total_biaya = $row['total_biaya'];
                                                    } else {
                                                        echo "Error: " . mysqli_error($koneksi);
                                                    }
                                                    ?>
                                                    <?= "Rp.". number_format($total_biaya, 2); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                        </div>

                        <!-- Grafik Pendapatan Harian -->
                        <div class="row">
                            <div class="col-xl-12 col-md-12 mb-4">
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Grafik Pendapatan Harian</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="pendapatanHarianChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                        // Ambil data pendapatan harian
                        $pendapatanHarian = [];
                        $hari = [];
                        $tanggalSekarang = date('Y-m-d');
                        for ($i = 6; $i >= 0; $i--) {
                            $tanggal = date('Y-m-d', strtotime("-$i days", strtotime($tanggalSekarang)));
                            
                            // Query untuk mengambil biaya potong berdasarkan tanggal
                            $sql = "SELECT SUM(biaya) as total_biaya FROM tb_transaksi WHERE DATE(tanggal) = '$tanggal'";
                            $result = mysqli_query($koneksi, $sql);
                            
                            if ($result) {
                                $row = mysqli_fetch_assoc($result);
                                $pendapatanHarian[] = $row['total_biaya'] ? $row['total_biaya'] : 0; // Jika NULL, set 0
                            } else {
                                $pendapatanHarian[] = 0; // Jika query gagal, set 0
                            }

                            $hari[] = date('d M Y', strtotime($tanggal)); // Format tanggal
                        }
                        ?>

                        <script>
                            var ctx = document.getElementById('pendapatanHarianChart').getContext('2d');
                            var pendapatanHarianChart = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: <?= json_encode($hari) ?>, // Menggunakan data hari
                                    datasets: [{
                                        label: 'Pendapatan Harian',
                                        data: <?= json_encode($pendapatanHarian) ?>, // Menggunakan data pendapatan
                                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                        borderColor: 'rgba(54, 162, 235, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        </script>

                    <?php elseif ($account['role'] == 'Capster') : ?>
                        <div class="row">

                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Pelanggan</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $jumlahPelanggan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pelanggan");
                                                    $row = mysqli_fetch_assoc($jumlahPelanggan);
                                                    ?>
                                                    <?= $row['total']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card border-left-primary shadow h-100 py-2 px-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Produk</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php
                                                    $jumlahProduk = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_produk");
                                                    $row = mysqli_fetch_assoc($jumlahProduk);
                                                    ?>
                                                    <?= $row['total']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Product Images Section -->
                        <div class="product-images">
                            <?php while ($data = mysqli_fetch_assoc($data_produk)) : ?>
                                <div class="product-card">
                                    <?php 
                                    $imagePath = $base_url . "assets/img/" . htmlspecialchars($data['nama_produk']) . ".jpg";
                                    if (file_exists("assets/img/" . $data['nama_produk'] . ".jpg")) : ?>
                                        <img src="<?= $imagePath; ?>" alt="Gambar Produk">
                                    <?php else : ?>
                                        <span class="text-muted">Tidak ada gambar</span>
                                    <?php endif; ?>
                                    <h5><?= htmlspecialchars($data['nama_produk']); ?></h5>
                                    <p>Rp. <?= number_format($data['harga'], 2, ',', '.'); ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once 'partikels/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php require_once 'partikels/javascript.php' ?>

</body>

</html>
