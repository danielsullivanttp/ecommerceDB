<?php

   session_start();
   
   header('Content-Type: application/json');

   if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
      echo json_encode(["success" => false, "message" => "Please login first."]);
      
      exit();
   }

   if ($_SESSION['role'] != 'admin') {
      echo json_encode(["success" => false, "message" => "Access Denied."]);
    
      exit();
   }

   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = getenv('DB_PASSWORD');
   $dbname = "main";
   $port = 3306;

   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

   if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
    
   if (!$conn) {
      echo json_encode(["success" => false, "message" => mysqli_connect_error()]);

      exit();
   }

   $action = $_POST['action'] ?? '';
   $productName = $_POST['productName'] ?? '';
   $description = $_POST['description'] ?? '';
   $price = $_POST['price'] ?? '';
   $stockQuantity = $_POST['stockQuantity'] ?? '';
   $imageURL = $_POST['imageURL'] ?? '';
   $category = $_POST['category'] ?? '';

   if ($action == 'addProduct') {
      $check = "SELECT * FROM Product
                WHERE productName='$productName'
               ";

      $result = mysqli_query($conn, $check);

      if (mysqli_num_rows($result) > 0) {
         echo json_encode(["success" => false, "message" => "That product already exists. Use Update Product instead."]);
      } else {
           $sql = "INSERT INTO Product(
                                   productName,
                                   description,
                                   price,
                                   stockQuantity,
                                   imageURL,
                                   category
                               )
                               VALUES(
                                  '$productName',
                                  '$description',
                                  '$price',
                                  '$stockQuantity',
                                  '$imageURL',
                                  '$category'
                               )";

           if (mysqli_query($conn, $sql)) {
              echo json_encode(["success" => true, "message" => "Product inserted successfully."]);
            
              exit();
           } else {
                echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
             }
        }
      } elseif ($action == 'updateProduct') {
           $check = "SELECT * FROM Product
                     WHERE productName='$productName'
                    ";

           $result = mysqli_query($conn, $check);

           if (mysqli_num_rows($result) > 0) {
              $sql = "UPDATE Product SET
                                     description='$description',
                                     price='$price',
                                     stockQuantity='$stockQuantity',
                                     imageURL='$imageURL',
                                     category='$category'
                      WHERE productName='$productName'
                     ";

              if (mysqli_query($conn, $sql)) {
                 echo json_encode(["success" => true, "message" => "Product updated successfully."]);
              } else {
                   echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
                }
           } else {
                echo json_encode(["success" => false, "message" => "Product does not exist. Use Add Product instead."]);
             }
        } elseif ($action == 'deleteProduct') {
             $check = "SELECT * FROM Product
                       WHERE productName='$productName'
                      ";

             $result = mysqli_query($conn, $check);

             if (mysqli_num_rows($result) > 0) {
                $sql = "DELETE FROM Product
                        WHERE productName='$productName'
                       ";

                if (mysqli_query($conn, $sql)) {
                   echo json_encode(["success" => true, "message" => "Product deleted successfully."]);
                } else {
                     echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
                  }
          } else {
               echo json_encode(["success" => false, "message" => "That product does not exist."]);
            }
        } else {
             echo json_encode(["success" => false, "message" => "Invalid action."]);
          }

   mysqli_close($conn);
