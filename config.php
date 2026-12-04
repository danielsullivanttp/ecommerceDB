<?php

$servername = "ecommercedb-45jp4t.db.enzonic.com";
$username = "u_0cjalcz1ji.ecommercedb-45jp4t";
$password = getenv('DB_PASSWORD');
$dbname = "main";
$port = 3306;

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();

if (!$conn) {
    die("Database initialization failed.");
}

if (!mysqli_real_connect(
    $conn,
    $servername,
    $username,
    $password,
    $dbname,
    $port,
    null,
    MYSQLI_CLIENT_SSL
)) {
    error_log("Database Connection Failed: " . mysqli_connect_error());
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

define('RESEND_API_KEY', getenv('RESEND_API_KEY'));
