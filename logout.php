<?php
session_start();

// data pas masuk dihapus, lalu kembali ke halaman login
$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
