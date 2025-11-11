<?php
require_once '../config/config.php';

if (isset($_SESSION['login'])) {
    header('Location: ' . $base_url);
    exit;
}

if (isset($_POST['submit'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Cek apakah username dan password sudah diisi
    if (empty($username) || empty($password)) {
        echo "
            <script>
                alert('Username atau password tidak boleh kosong!');
                window.location.href = '';
            </script>
        ";
    } else {
        $query = "SELECT * FROM `tb_users` WHERE `username` = '$username'";
        $result = mysqli_query($koneksi, $query);
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if ($password == $row['password']) {
                if ($row['role'] == 'Admin') {
                    $_SESSION['login'] = true;
                    $_SESSION['id'] = $row['user_id'];
                    echo "
                    <script>
                        alert('Anda Berhasil Login');
                        window.location.href = '../';
                    </script>
                ";
                } elseif ($row['role'] == 'Capster') {
                    $_SESSION['login'] = true;
                    $_SESSION['id'] = $row['user_id'];
                    echo "
                    <script>
                        alert('Anda Berhasil Login');
                        window.location.href = '../';
                    </script>
                ";
                }
            } else {
                echo "
                    <script>
                        alert('Password Anda Salah');
                        window.location.href = 'login.php';
                    </script>
                ";
            }
        } else {
            echo "
                <script>
                    alert('Username Anda Tidak Terdaftar');
                    window.location.href = 'login.php';
                </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login</title>

    <!-- Custom fonts for this template-->
    <link href="<?= $base_url ?>assets/vendors/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= $base_url ?>assets/css/sb-admin-2.css" rel="stylesheet">
    <style>
        .logo-cut {
            height: 218px;
        }

        .logo-b {
            height: 200px;
        }

        .headtag {
            font-weight: 700;
            font-size: 25px;
            line-height: 30px;
            color: #ffc300;
        }

        .subtag {
            font-weight: 700;
            font-size: 20px;
            line-height: 24px;
            color: #b9b9a4;
        }

        .visitag {
            font-weight: 600;
            font-size: 18px;
            line-height: 22px;
            text-align: center;
            color: #837d7d;
        }


        @media only screen and (max-width: 568px) {
            .logo-cut {
                height: 100px;
            }

            .logo-b {
                height: 90px;
            }
        }
    </style>
    <!-- <link href="<?= $base_url ?>assets/css/login.css" rel="stylesheet"> -->

</head>

<body class="bg-gradient-info">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center align-items-center vh-100">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block">
                                <div class="p-5">
                                    <div class="d-flex flex-column justify-content-center align-items-center ms-4 me-4">
                                        <div class="d-flex logo align-items-center justify-content-center">
                                            <img class="logo-cut" src="<?= $base_url ?>assets/img/logo-ct.png" />
                                            <img class="logo-b" src="<?= $base_url ?>assets/img/logo1.png" />
                                        </div>
                                        <h2 class="text-center headtag">31 Barbershop</h2>
                                        <h2 class="text-center subtag">Layanan Pangkas Rambut Profesional</h2>
                                        <h2 class="text-center visitag mt-1">"Tampil Keren dan Percaya Diri dengan Gaya Terbaik di 31 Barbershop"</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center mt-5">
                                        <h1 class="h4 text-gray-900 mb-4">Silahkan Masuk</h1>
                                    </div>
                                    <form class="user" action="" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" name="username" id="username" placeholder="Enter Username..." autocomplete="off" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" name="password" id="password" placeholder="Enter Password..." autocomplete="off" required>
                                        </div>

                                        <button type="submit" name="submit" class="btn btn-info btn-user btn-block">
                                            Login
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= $base_url ?>assets/vendors/jquery/jquery.min.js"></script>
    <script src="<?= $base_url ?>assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= $base_url ?>assets/vendors/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= $base_url ?>assets/js/sb-admin-2.min.js"></script>

</body>

</html>