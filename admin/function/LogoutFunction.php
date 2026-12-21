<?php
session_start();

// hapus variabel sessionnya
$_SESSION = array();

//unset semua data session
session_unset();

// Hancurkan session
session_destroy();

//back to login
header("Location:pages/login/index.php");
exit();
