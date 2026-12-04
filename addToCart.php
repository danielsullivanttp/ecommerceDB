<?php

   session_start();
   
   header("Content-Type: application/json");

   $cleanCart = [];
   
   if (!empty($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
      foreach ($_SESSION["cart"] as $k => $v) {
         $idKey = (int)$k;
         $qtyVal = (int)$v;
         
         if ($idKey > 0 && $qtyVal > 0) {
            $cleanCart[$idKey] = $qtyVal;
         }
      }
   }

   $_SESSION["cart"] = $cleanCart;

   $rawId = $_POST["productId"] ?? $_POST["productID"] ?? $_POST["id"] ?? 0;
   $productId = (int)$rawId;
   $action = $_POST["action"] ?? "add";

   if ($productId <= 0 || ($action !== "add" && $action !== "remove")) {
      echo json_encode(["success" => false, "message" => "Invalid request."]);
   
      exit;
   }

   $conn = mysqli_connect("ecommercedb-45jp4t.db.enzonic.com", "u_0cjalcz1ji.ecommercedb-45jp4t", getenv('DB_PASSWORD'), "main", 3306);

   if (!$conn) {
      http_response_code(500);
    
      echo json_encode(["success" => false, "message" => "Database connection failed."]);
      
      exit;
   }

   $sql = "SELECT stockQuantity FROM Product WHERE productID = $productId LIMIT 1";
   $result = mysqli_query($conn, $sql);
   $row = $result ? mysqli_fetch_assoc($result) : null;
   
   mysqli_close($conn);

   if (!$row) {
      echo json_encode(["success" => false, "message" => "Product not found."]);
      
      exit;
   }

   $maxStock = (int)$row["stockQuantity"];
   $currentQty = $_SESSION["cart"][$productId] ?? 0;

   if ($action === "add") {
      if ($currentQty >= $maxStock) {
         echo json_encode(["success" => false, "message" => "No more stock available for this item."]);
        
         exit;
      }
    
      $newQty = $currentQty + 1;
   
      $_SESSION["cart"][$productId] = $newQty;
   
   } else {
        if ($currentQty <= 0) {
           echo json_encode(["success" => false, "message" => "Item is not in cart."]);
        
           exit;
        }
    
        $newQty = $currentQty - 1;
    
        if ($newQty > 0) {
           $_SESSION["cart"][$productId] = $newQty;
        
        } else {
             unset($_SESSION["cart"][$productId]);
          }
     }

   $totalCartCount = array_sum($_SESSION["cart"]);

   echo json_encode(["success" => true, "productId" => $productId, "quantity" => $newQty, "remainingStock" => max(0, $maxStock - $newQty), "cartCount" => $totalCartCount]);

   exit;