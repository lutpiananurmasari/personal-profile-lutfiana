<?php
include 'visitor/database/connection.php';

// Ambil semua data portfolio dari database
$portfolio = mysqli_query($conn, "SELECT * FROM portfolio_section ORDER BY id DESC");
