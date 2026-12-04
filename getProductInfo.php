<?php
   
   header('Content-Type: application/json');

   require_once __DIR__ . '/config.php';

   $sql = "SELECT * FROM product ORDER BY category, productName";

   $result = mysqli_query($conn, $sql);

   if (!$result) {
      http_response_code(500);
      echo json_encode(["error" => "Query failed"]);
      exit;
   }

   $products = [];

   while ($row = mysqli_fetch_assoc($result)) {
      $products[] = $row;
   }

   echo json_encode($products);

   mysqli_close($conn);
  
   exit;