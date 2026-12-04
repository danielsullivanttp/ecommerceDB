<?php

   $servername = "ecommercedb-45jp4t.db.enzonic.com";
   $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
   $password = getenv('DB_PASSWORD');
   $dbname = "main";
   $port = 3306;
   
   $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
   
   if(!$conn) {
      die("Connection failed: " . mysqli_connect_error());
   }

   $sql = "SELECT * FROM Product ORDER BY category, productName";
   $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
   <html>
      <head>
         <title>Sit&Shop</title>
         <h1>Welcome to Sit & Shop</h1>
         <h2>Your One Stop Shop For All Things Everything<h2>
      </head>
      <body>
         <h1>Product Catalog</h1>

         <?php
            while($row = mysqli_fetch_assoc($result))
            {
         ?>
         <div>
            <img src="images/<?php echo $row['imageURL'] ?>" width="200"><br>
            <strong><?php echo $row['productName']; ?></strong><br>
            Price: $<?php echo $row['price']; ?><br>
            Description: <?php echo $row['description']; ?><br>
            Quantity: <?php echo $row['stockQuantity']; ?><br>
            <form method="post" action="shoppingCart.php">
               <input type="hidden" name="productID" value="<?php echo $row['productID']; ?>">
               <button type="submit">Add To Cart</button>
            </form><br><hr><br>              
         </div>
         <?php
           }
         ?>
      </body>
   </html>