<?php
   
   session_start();

   header("Content-Type: application/json");

   $conn = mysqli_connect("localhost", "root", "", "ecommerceDB");
   
   if (!$conn) {
      http_response_code(500);
      echo json_encode([]);
      exit;
   }

   $products = [];

   if (!empty($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
      foreach ($_SESSION["cart"] as $productID => $qty) {
         $id = (int)$productID;
         $count = (int)$qty;
         
         if ($id <= 0 || $count <= 0) {
            continue;
         }

         $sql = "SELECT * FROM Product 
                 WHERE productID = $id
                ";
         
         $result = mysqli_query($conn, $sql);

         if ($result && ($row = mysqli_fetch_assoc($result))) {
            for ($i = 0; $i < $count; $i++) {
               $products[] = $row;
            }
         }
      }
   }

   echo json_encode($products);
  
   mysqli_close($conn);

   exit;