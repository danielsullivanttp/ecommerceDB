<?php

   $servername = "gateway01.us-west-2.prod.aws.tidbcloud.com";
   $username = "YOUR_TIDB_USERNAME";
   $password = getenv('DB_PASSWORD');
   $dbname = "ecommerceDB";
   $port = 4000;

   $conn = mysqli_init();

   mysqli_ssl_set(
      $conn,
      NULL,
      NULL,
      __DIR__ . "/tidb-ca.pem",
      NULL,
      NULL
   );

   if (!mysqli_real_connect(
      $conn,
      $servername,
      $username,
      $password,
      $dbname,
      $port,
      NULL,
      MYSQLI_CLIENT_SSL
   )) {
      error_log("Database connection failed: " . mysqli_connect_error());
      die("Database connection failed.");
   }

   mysqli_set_charset($conn, "utf8mb4");
