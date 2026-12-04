<?php

   session_start();
 
   if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false) {
      echo json_encode(["success" => false, "message" => "Please log in first."]);
 
      exit();
   }
 
   if($_SESSION['role'] != 'admin') {
      echo json_encode(["success" => false, "message" => "Access Denied."]);
 
      exit();
   }
 
   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = "YOUR_ENZONIC_PASSWORD";
   $dbname = "main";
   $port = 3306;

   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
 
   if(!$conn) {
      echo json_encode(["success" => false, "message" => mysqli_connect_error()]);
 
      exit();
   }
 
   if(isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
      $username = $_POST['username'];
      $email = $_POST['email'];
      $password = $_POST['password'];
 
      $check = "SELECT * FROM Users
                WHERE username='$username'
                OR email='$email'
               ";
 
      $result = mysqli_query($conn, $check);
 
      if(mysqli_num_rows($result) > 0) {
         echo json_encode(["success" => false, "message" => "Username or email already exists."]);
      } else {
           $sql = "INSERT INTO Users(
                                 username,
                                 email,
                                 password,
                                 role
                               )
                               VALUES(
                                  '$username',
                                  '$email',
                                  '$password',
                                  'admin'
                               )";
 
           if(mysqli_query($conn, $sql)) {
              echo json_encode(["success" => true, "message" => "Administrator created successfully."]);
           } else {
                echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
             }
        }
   } else {
        echo json_encode(["success" => false, "message" => "Missing required information."]);
     }
 
   mysqli_close($conn);
