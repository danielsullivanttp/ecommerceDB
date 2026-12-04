<?php

   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "ecommerceDB";

   $conn = mysqli_connect($servername, $username, $password, $dbname);

   if (!$conn) {
      die("Database Connection Failed: " . mysqli_connect_error());
   }

   define('RESEND_API_KEY', getenv('RESEND_API_KEY'));

