<?php
require_once '../../config/config.php';
$title = "Laporan Keuangan";

$data_uang = mysqli_query($koneksi, "SELECT * FROM `tb_keuangan`");
// Menghitung total pemasukan dan pengeluaran berdasarkan kategori
$kategori_data = [];
while ($row = mysqli_fetch_assoc($data_uang)) {
    $kategori = $row['kategori'];
    $jumlah = (float)$row['jumlah'];

    if (!isset($kategori_data[$kategori])) {
        $kategori_data[$kategori] = ['pemasukan' => 0, 'pengeluaran' => 0];
    }

    if ($row['tipe'] == 'Pemasukan') {
        $kategori_data[$kategori]['pemasukan'] += $jumlah;
    } else {
        $kategori_data[$kategori]['pengeluaran'] += $jumlah;
    }
}

// Siapkan data untuk grafik
$kategori_labels = array_keys($kategori_data);
$pemasukan_values = array_column($kategori_data, 'pemasukan');
$pengeluaran_values = array_column($kategori_data, 'pengeluaran');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../../partikels/head.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                                                <th>Deskripsi</th>
                                                <th>Kategori</th>
                                                <th>Jumlah</th>
                                                <th>Tipe</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; ?>
                                            <?php foreach ($data_uang as $data) : ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['deskripsi'] ?></td>
                                                    <td><?= $data['kategori'] ?></td>
                                                    <td><?= number_format($data['jumlah'], 2, ',', '.') ?></td>
                                                    <td><?= $data['tipe'] ?></td>
                                                    <td>
                                                        <a href="<?= $base_url ?>admin/laporan-keuangan/delete.php?id=<?= $data['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Grafik Keuangan -->
                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <canvas id="keuanganChart"></canvas>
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

    <script>
    // Perbaiki konteks pengambilan elemen canvas
    const ctx = document.getElementById('keuanganChart').getContext('2d');

    // Pastikan dataset dan label dirender sebagai array yang valid di JavaScript
    const keuanganChart = new Chart(ctx, {
        type: 'line', // Tipe grafik
        data: {
            labels: <?= json_encode($kategori_labels) ?>,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: <?= json_encode($pemasukan_values) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 1)', // Warna untuk pemasukan
                    borderColor: 'rgba(54, 162, 235, 1)', // Warna border
                    borderWidth: 3 // Ketebalan border
                },
                {
                    label: 'Pengeluaran',
                    data: <?= json_encode($pengeluaran_values) ?>,
                    backgroundColor: 'rgba(237, 23, 23)', // Warna untuk pengeluaran
                    borderColor: 'rgba(237, 23, 23)', // Warna border
                    borderWidth: 3 // Ketebalan border
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top', // Posisi legend
                },
                title: {
                    display: true,
                    text: 'Grafik Keuangan Berdasarkan Kategori' // Judul grafik
                }
            },
            scales: {
                y: {
                    beginAtZero: true // Awal skala dimulai dari 0
                }
            }
        }
    });
</script>

    <?php require_once '../../partikels/javascript.php' ?>

</body>

</html>