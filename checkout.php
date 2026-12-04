<?php

   session_start();

   if (!isset($_SESSION['userID'])) {
      header("Location: login.html");
      exit();
   }
?>
<!DOCTYPE html>
   <html>
      <head>
         <title>Checkout</title>
         <link rel="stylesheet" href="styles.css">
      </head>
      <body>
         <h1>Checkout</h1>
         <form action="processOrder.php" method="post" class="checkout-form">
            Address:<br> 
            <input type="text" name="address" required>
            
	    City:<br>   
            <input type="text" name="city" required>
            
  	    State:<br> 
            <input type="text" name="state" maxlength="2" required>
            
	    Zip Code:<br> 
            <input type="text" name="zipCode" required>
            
	    <button type="submit">Complete Order</button>
            <button id="continueShoppingBtn" onclick="window.location.href='index.php'">Continue Shopping</button>         
	 </form>  
      </body>
   </html>