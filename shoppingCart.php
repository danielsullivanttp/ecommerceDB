<?php
   session_start();
?>
<!DOCTYPE html>
   <html>
      <head>
         <title>Shopping Cart</title>
         <link rel="stylesheet" href="styles.css">
      </head>
      <body>
         <h1>Shopping Cart</h1>
         <div id="cartContainer">Loading cart...</div>
         <script>
            fetch("getCart.php")
            .then(response => {
               if (!response.ok) {
                  throw new Error("HTTP status " + response.status);
               }
               
               return response.json();
            })
            .then(products => {
               const container = document.getElementById("cartContainer");

               if (!Array.isArray(products) || products.length === 0) {
                  container.innerHTML = `<p>Your cart is empty.</p>
                                         <button type="button" onclick="window.location.href='catalog.php'">Continue Shopping</button>
                                         <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                                         <button type="button" onclick="window.location.href='adminProducts.html'">Back to Admin Page</button>
                                         <?php } ?>`;
                  return;                 
               }
               
               let subtotal = 0;

               let html = `<table border="1">
                          <tr>
                          <th>Product</th>
                          <th>Price</th>
                          </tr>`

               products.forEach(product => {
                  const unitPrice = parseFloat(product.price) || 0;
                  subtotal += unitPrice;

                  html += `<tr>
                           <td>${product.productName}</td>
                           <td>$${unitPrice.toFixed(2)}</td>
                           </tr>`
                  });

                  html +=`</table>
                          <h3>Subtotal: $${subtotal.toFixed(2)}</h3>
                          <form action="checkout.php" method="post">
                             <button type="submit">Checkout</button>
                             <button type="button" id="continueShoppingBtn" onclick="window.location.href='index.php'">Continue Shopping</button>
                          </form>`;

                  container.innerHTML = html;
               })
               .catch(err => {
                  console.error(err);

                  document.getElementById("cartContainer").innerHTML = "<p>Unable to load cart items.</p>";
               });
         </script>
      </body>
   </html>