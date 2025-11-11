<?php
require_once '../../config/config.php';
$title = "Potongan Harga";

// Mengambil data transaksi dari tb_transaksi
$data_transaksi = mysqli_query($koneksi, "SELECT * FROM `tb_transaksi`");

// Inisialisasi total pendapatan dan array untuk capster
$total_pemilik = 0;
$total_capster = 0;
$capster_data = [];

// Memeriksa apakah query berhasil
if (!$data_transaksi) {
    echo "Error: " . mysqli_error($koneksi);
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../../partikels/head.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .highlight {
            background-color: #f9f9f9;
        }
        .total-info {
            margin-top: 30px;
            background-color: #f8f9fc;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
        .total-info h4 {
            margin-bottom: 15px;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">
        <?php require_once '../../partikels/sidebar.php' ?>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">
                <?php require_once '../../partikels/navbar.php' ?>

                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                        Potongan Harga
                                    </h6>
                                </div>
                                <div class="card-body table-responsive">
                                    <table id="example" class="table table-striped table-sm" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Produk</th>
                                                <th>Biaya</th>
                                                <th>Pemilik (60%)</th>
                                                <th>Capster (40%)</th>
                                                <th>Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($data = mysqli_fetch_assoc($data_transaksi)) :
                                                $biaya = $data['biaya'];
                                                // Cek apakah produk adalah 'pangkas'
                                                if ($data['tipe'] == 'pangkas') {
                                                    $pemilik_share = $biaya * 0.60;
                                                    $capster_share = $biaya * 0.40;
                                                } else {
                                                    $pemilik_share = $data['biaya'];
                                                    $capster_share = 0;
                                                }

                                                // Menjumlahkan total pendapatan pemilik dan capster
                                                $total_pemilik += $pemilik_share;
                                                $total_capster += $capster_share;

                                                // Menambahkan capster ke array jika belum ada
                                                if (!isset($capster_data[$data['capster']])) {
                                                    $capster_data[$data['capster']] = 0;
                                                }

                                                // Menambahkan pendapatan capster
                                                $capster_data[$data['capster']] += $capster_share;
                                            ?>
                                                <tr class="<?= ($no % 2 == 0) ? 'highlight' : '' ?>">
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['nama'] ?></td>
                                                    <td><?= $data['produk'] ?></td>
                                                    <td>Rp. <?= number_format($biaya, 0, ',', '.') ?></td>
                                                    <td>Rp. <?= number_format($pemilik_share, 0, ',', '.') ?></td>
                                                    <td>Rp. <?= number_format($capster_share, 0, ',', '.') ?></td>
                                                    <td><?= $data['tanggal'] ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Informasi Total Pendapatan -->
                    <div class="total-info">
                        <h4>Total Pendapatan</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <p><strong>Pemilik (60%)</strong>: Rp. <?= number_format($total_pemilik, 0, ',', '.') ?></p>
                            </div>
                            <div class="col-lg-6">
                                <p><strong>Capster (40%)</strong>: Rp. <?= number_format($total_capster, 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Grafik Pendapatan -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Grafik Pendapatan Pemilik dan Capster</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="pendapatanChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>

            <?php require_once '../../partikels/footer.php' ?>

        </div>

    </div>

    <?php require_once '../../partikels/javascript.php' ?>

    <script>
        var ctx = document.getElementById('pendapatanChart').getContext('2d');
        var pendapatanChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pemilik', <?php echo "'" . implode("', '", array_keys($capster_data)) . "'"; ?>], // Menambahkan label Capster
                datasets: [{
                    label: 'Pendapatan',
                    data: [<?= $total_pemilik ?>, <?php echo implode(', ', array_values($capster_data)); ?>], // Menambahkan data Capster
                    backgroundColor: ['#28a745', '#ffc107', '#007bff', '#e0a800'],
                    borderColor: ['#218838', '#e0a800', '#0062cc', '#d39e00'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp. ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>
