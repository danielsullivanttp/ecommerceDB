<?php

   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = getenv('DB_PASSWORD');
   $dbname = "main";
   $port = 3306;
   
   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

   if (!$conn) {
    error_log("Database Connection Failed: " . mysqli_connect_error());
    die("Database connection failed. Check Render logs.");
   }

   define('RESEND_API_KEY', getenv('RESEND_API_KEY'));

