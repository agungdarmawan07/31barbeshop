<?php
require_once '../config/config.php';
$title = "Profile";

$res = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM `tb_users` WHERE `user_id` = '$id'"));

if (isset($_POST['admin'])) {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $query  = "UPDATE `tb_users` SET `username`='$username',`email`='$email',`password`='$password' WHERE `user_id`='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diperbaharui');
                window.location.href = '';
            </script>
        ";
    } else {
        echo ("Erorr : " . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
}

if (isset($_POST['capster'])) {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $query  = "UPDATE `tb_users` SET `username`='$username',`email`='$email',`password`='$password' WHERE `user_id`='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diperbaharui');
                window.location.href = './';
            </script>
        ";
    } else {
        echo ("Erorr : " . mysqli_error($koneksi));
    }

    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once '../partikels/head.php' ?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once '../partikels/sidebar.php' ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once '../partikels/navbar.php' ?>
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
                            <?php if ($account['role'] == 'Admin') : ?>
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                            Edit Data <?= $title ?>
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="post">
                                            <div class="form-group row">
                                                <label for="username" class="col-sm-2 col-form-label">Username</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" name="username" id="username" autocomplete="off" placeholder="Masukan Username" value="<?= $res['username'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                                <div class="col-sm-10">
                                                    <input type="email" class="form-control" name="email" id="email" autocomplete="off" placeholder="Masukan Email" value="<?= $res['email'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="password" class="col-sm-2 col-form-label">Password</label>
                                                <div class="col-sm-10">
                                                    <textarea name="password" id="password" cols="30" rows="3" class="form-control" placeholder="Masukan Password" required><?= $res['password'] ?></textarea>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button type="submit" name="admin" class="btn btn-info btn-sm">Ubah</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php elseif ($account['role'] == 'Capster') : ?>
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary d-flex justify-content-between align-items-center">
                                            Edit Data <?= $title ?>
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="post">
                                            <div class="form-group row">
                                                <label for="username" class="col-sm-2 col-form-label">Username</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" name="username" id="username" autocomplete="off" placeholder="Masukan Username" value="<?= $res['username'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                                <div class="col-sm-10">
                                                    <input type="email" class="form-control" name="email" id="email" autocomplete="off" placeholder="Masukan Email" value="<?= $res['email'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="password" class="col-sm-2 col-form-label">Password</label>
                                                <div class="col-sm-10">
                                                    <textarea name="password" id="password" cols="30" rows="3" class="form-control" placeholder="Masukan Password" required><?= $res['password'] ?></textarea>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button type="submit" name="capster" class="btn btn-info btn-sm">Ubah</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>


                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once '../partikels/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php require_once '../partikels/javascript.php' ?>

</body>

</html>