<?php
$servername = "gateway01.us-west-2.prod.aws.tidbcloud.com";
$username   = "2mQLb81LoHD5WXm.root";
$password   = getenv('DB_PASSWORD');
$dbname     = "ecommerceDB"; // matches the database created above
$port       = 4000;

$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

if (!mysqli_real_connect($conn, $servername, $username, $password, $dbname, $port, NULL, MYSQLI_CLIENT_SSL)) {
    header('Content-Type: application/json');
    die(json_encode([
        "success" => false, 
        "message" => "Database connection failed: " . mysqli_connect_error()
    ]));
}
