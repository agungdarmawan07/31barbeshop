<?php
session_start();

// Hapus session pengguna
session_destroy();
session_unset();

// Redirect ke halaman login
header("Location: login.php");
exit;
