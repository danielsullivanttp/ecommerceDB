<?php

   session_start();

   require_once __DIR__ . '/config.php';
   require_once 'emailFunctions.php';

   if (!isset($_SESSION['userID'])) {
      die("You must be logged in.");
   }

   if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
      die("Your cart is empty.");
   }

   if (!isset($_POST['address']) || !isset($_POST['city']) || !isset($_POST['state']) || !isset($_POST['zipCode'])) {
      die("Missing customer information.");
   }

   $userID = $_SESSION['userID'];

   mysqli_begin_transaction($conn);

   $address = trim($_POST['address']);
   $city = trim($_POST['city']);
   $state = trim($_POST['state']);
   $zipCode = trim($_POST['zipCode']);

   $sql = "SELECT customerID
        FROM Customer
        WHERE userID = ?
       ";

   $stmt = mysqli_prepare($conn, $sql);

   if (!$stmt) {
      die("Prepare failed: " . mysqli_error($conn));
   }

   mysqli_stmt_bind_param($stmt, "i", $userID);

   mysqli_stmt_execute($stmt);

   $result = mysqli_stmt_get_result($stmt);

   $customer = mysqli_fetch_assoc($result);

   if (!$customer) {
      $idResult = mysqli_query($conn, "SELECT COALESCE(MAX(customerID), 0) + 1 AS nextID FROM Customer FOR UPDATE");

      $idRow = mysqli_fetch_assoc($idResult);

      $customerID = $idRow['nextID'];

      $sql = "INSERT INTO Customer(
                             customerID,
                             userID,
                             address,
                             city,
                             state,
                             zipCode
                          )
                          VALUES(
                             ?,
                             ?,
                             ?,
                             ?,
                             ?,
                             ?
                          )";

      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
         die("Prepare failed: " . mysqli_error($conn));
      }

      mysqli_stmt_bind_param($stmt, "iissss", $customerID, $userID, $address, $city, $state, $zipCode);

     if (!mysqli_stmt_execute($stmt)) {
        die("Customer insert failed: " . mysqli_error($conn));
     } 
   } else {
       $customerID = $customer['customerID'];
     }

   $subTotal = 0;

   foreach ($_SESSION['cart'] as $productID => $quantity) {
      $sql = "SELECT price
              FROM Product
              WHERE productID = ?
             ";

      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
         die("Prepare failed: " . mysqli_error($conn));
      }

      mysqli_stmt_bind_param($stmt, "i", $productID);

      mysqli_stmt_execute($stmt);

      $result = mysqli_stmt_get_result($stmt);

      $product = mysqli_fetch_assoc($result);

      if ($product) {
         $subTotal += ($product['price'] * $quantity);
      }
   }

   $tax = round($subTotal * 0.08, 2);
   $total = round($subTotal + $tax, 2);

   $status = "Placed";

   $idResult = mysqli_query($conn, "SELECT COALESCE(MAX(purchaseID), 0) + 1 AS nextID FROM Purchase FOR UPDATE");

   if (!$idResult) {
      die("Purchase ID generation failed: " . mysqli_error($conn));
   }

   $idRow = mysqli_fetch_assoc($idResult);
   $purchaseID = $idRow['nextID'];

   $sql = "INSERT INTO Purchase(
                          purchaseID,
                          purchaseDate,
                          subTotal,
                          tax,
                          total,
                          status,
                          customerID
                       )
                       VALUES(
                          ?,
                          CURDATE(),
                             ?,
                             ?,
                             ?,
                             ?,
                             ?
                          )";

   $stmt = mysqli_prepare($conn, $sql);

   if (!$stmt) {
      die("Prepare failed: " . mysqli_error($conn));
   }

   mysqli_stmt_bind_param($stmt, "idddsi", $purchaseID, $subTotal, $tax, $total, $status, $customerID);

   if (!mysqli_stmt_execute($stmt)) {
      die("Purchase insert failed: " . mysqli_error($conn));
   }

   $idResult = mysqli_query($conn, "SELECT COALESCE(MAX(purchaseItemID), 0) + 1 AS nextID FROM PurchaseItem FOR UPDATE");

   if (!$idResult) {
      die("Purchase item ID generation failed: " . mysqli_error($conn));
   }

   $idRow = mysqli_fetch_assoc($idResult);
   $nextPurchaseItemID = (int)$idRow['nextID'];

   foreach ($_SESSION['cart'] as $productID => $quantity) {
      $sql = "SELECT price
              FROM Product
              WHERE productID = ?
             ";

      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
         die("Prepare failed: " . mysqli_error($conn));
      }

      mysqli_stmt_bind_param($stmt, "i", $productID);

      mysqli_stmt_execute($stmt);

      $result = mysqli_stmt_get_result($stmt);

      $product = mysqli_fetch_assoc($result);

      if (!$product) {
         continue;
      }

      $unitPrice = $product['price'];

      $purchaseItemID = $nextPurchaseItemID++;

      $sql = "INSERT INTO PurchaseItem(
                                   purchaseItemID,
                                   quantity,
                                   unitPrice,
                                   productID,
                                   purchaseID
                          )
                          VALUES(
                             ?,
                             ?,
                             ?,
                             ?,
                             ?
                          )";

      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
         die("Prepare failed: " . mysqli_error($conn));
      }

      mysqli_stmt_bind_param($stmt, "iidii", $purchaseItemID, $quantity, $unitPrice, $productID, $purchaseID);

      if (!mysqli_stmt_execute($stmt)) {
         die("PurchaseItem insert failed: " . mysqli_error($conn));
      }

      $sql = "UPDATE Product
              SET stockQuantity = stockQuantity - ?
              WHERE productID = ?
             ";

      $stmt = mysqli_prepare($conn, $sql);

      if (!$stmt) {
         die("Prepare failed: " . mysqli_error($conn));
      }

      mysqli_stmt_bind_param($stmt, "ii", $quantity, $productID);

      if (!mysqli_stmt_execute($stmt)) {
         die("Inventory update failed: " . mysqli_error($conn));
      }
   }

   $sql = "SELECT username, email
           FROM Users
           WHERE userID = ?
          ";

   $stmt = mysqli_prepare($conn, $sql);

   if (!$stmt) {
      die("Prepare failed: " . mysqli_error($conn));
   }

   mysqli_stmt_bind_param($stmt, "i", $userID);

   mysqli_stmt_execute($stmt);

   $result = mysqli_stmt_get_result($stmt);

   $user = mysqli_fetch_assoc($result);

   if (!$user) {
      die("User not found.");
   }

   $customerName = $user['username'];
   $customerEmail = $user['email'];

   if (!mysqli_commit($conn)) {
      die("Order commit failed: " . mysqli_error($conn));
   }

   sendOrderNotification($customerName, $customerEmail, $purchaseID, $total);

   sendCustomerConfirmation($customerName, $customerEmail, $purchaseID, $total);

   unset($_SESSION['cart']);

   if (headers_sent($file, $line)) {
    die("Headers already sent in $file on line $line");
   }
   
   header("Location: orderConfirmation.php");

   exit();
