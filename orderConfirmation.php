<?php

   session_start();

   if (!isset($_SESSION['userID'])){
      header("Location: login.html");
      exit();
   }
?>
<!DOCTYPE html>
   <html>
      <head>
         <title>Order Confirmation</title>
         <link rel="stylesheet" href="styles.css">	
      </head>
      <body>
         <div class="confirmation-container">

         <h1>Order Placed Successfully!</h1>

         <p>Thank you for your purchase.</p>
         <p>Your order has been received and is now being processed.</p>
         <p>A confirmation email has been sent to your email address.</p>

         <button onclick="window.location.href='index.php'">Continue Shopping</button>
         </div>
      </body>
   </html> 