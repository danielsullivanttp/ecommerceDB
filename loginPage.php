<?php

   session_start();

   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = "YOUR_ENZONIC_PASSWORD";
   $dbname = "main";
   $port = 3306;

   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

   if(!$conn){
      echo json_encode(["success" => false, "message" => "Database connection failed"]);
      exit();
   }

   if(isset($_POST['username']) && isset($_POST['email']) &&isset($_POST['password'])){
      $user = $_POST['username'];
      $email = $_POST['email'];
      $pass = $_POST['password'];

      $sql = "SELECT * FROM Users
              WHERE username='$user'
              AND email='$email'
              AND password='$pass'
             ";

      $result = mysqli_query($conn, $sql);

      if(mysqli_num_rows($result) > 0){
         $row = mysqli_fetch_assoc($result);

         session_regenerate_id(true);

         $_SESSION['loggedin'] = true;
         $_SESSION['userID'] = $row['userID'];
         $_SESSION['username'] = $row['username'];
         $_SESSION['email'] = $row['email'];
         $_SESSION['role'] = $row['role'];

         echo json_encode(["success" => true, "role" => $row['role']]);
      } else {
           echo json_encode(["success" => false, "message" => "Username, email, or password is incorrect."]);
        }
   } else {
        echo json_encode(["success" => false, "message" => "Please provide all login information."]);
     }

   mysqli_close($conn);
