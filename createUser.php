<?php

   header('Content-Type: application/json');

   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = getenv('DB_PASSWORD');
   $dbname = "main";
   $port = 3306;
   
   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

   if(!$conn) {
      echo json_encode(["success" => false, "message" => "Database connection failed."]);
      
      exit();
   }

   $user = $_POST['username'] ?? '';
   $email = $_POST['email'] ?? '';
   $pass = $_POST['password'] ?? '';

   if($user == '' || $email == '' || $pass == '') {
      echo json_encode(["success" => false, "message" => "Please fill in all fields."]);
      
      exit();
   }

   $check = "SELECT * FROM Users
             WHERE username='$user'
             OR email='$email'
            ";

   $result = mysqli_query($conn, $check);

   if(mysqli_num_rows($result) > 0) {
      echo json_encode(["success" => false, "message" => "Username or email already exists."]);
      
      exit();
   }

   $sql = "INSERT INTO Users(
                         username,
                         email,
                         password,
                         role
                       )
                       VALUES(
                          '$user',
                          '$email',
                          '$pass',
                          'customer'
                       )";

   if(mysqli_query($conn, $sql)) {
      echo json_encode(["success" => true, "message" => "Account created successfully."]);
   } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
     }

   mysqli_close($conn);