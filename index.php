<?php

   session_start();

   if (!isset($_SESSION['user_id']) && !isset($_SESSION['username']) && !isset($_SESSION['loggedin'])) {
      header("Location: login.html");
      exit();
}
?>
<!DOCTYPE html>
   <html>
      <head>
         <title>Sit & Shop Catalog</title>
         <link rel="stylesheet" href="styles.css">   
      </head>
      <body>
         <?php
            if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
         ?>
         <a href="adminProducts.html" class="nav-link">Admin Dashboard</a>
         <?php
            }
         ?>
         <a href="login.html">Logout</a>
         
         <h1>Sit & Shop Catalog</h1>

         <button id="viewCartBtn" onclick="window.location.href='shoppingCart.php'">View Cart</button>
	     <button type="button" id="clearCartBtn">Clear Cart</button>

         <p>Welcome! Your login succeeded and brought you to the catalog page.</p>
         <p id="statusMessage"></p>
         <p id="cartStatus"></p>
    
         <div id="catalogList"></div>
         <script>
            document.getElementById("clearCartBtn").addEventListener("click", () => {
               fetch("clearCart.php")
               .then(response => response.json())
               .then(result => {
                  const cartStatus = document.getElementById("cartStatus");

                  if (result.success) {
                     cartStatus.textContent = result.message;
                  } else {
                     cartStatus.textContent = "Could not clear cart.";
                  }
               })
               .catch(error => {
                  console.error(error);
                  document.getElementById("cartStatus").textContent = "Error clearing cart.";
               });
            });

            fetch("getProductInfo.php")
            .then(response => {
               if (!response.ok) {
                  throw new Error("HTTP status " + response.status);
               }
        
               return response.json();
            })
            .then(data => {
	       const statusEl = document.getElementById("statusMessage");
               const listEl = document.getElementById("catalogList");

               if (!Array.isArray(data) && data && data.success === false) {
                  statusEl.textContent = data.message || "Could not load products.";
                  return;
               }

               const products = Array.isArray(data) ? data : (data.products || []);

               if (products.length === 0) {
                  statusEl.textContent = "No products available.";
                  return;
               }

               statusEl.textContent = "";
               listEl.innerHTML = "";

               const cardMap = new Map();
 
               products.forEach(product => {
                  const productId = Number(product.productID || product.id || 0);
                  const name = product.productName || product.name || "Untitled Product";
                  const price = Number(product.price || 0).toFixed(2);
                  const rawSrc = product.imageURL || product.image_url || product.image || "";
                  const trimmed = String(rawSrc).trim();

                  let imgSrc = "";

                  if (trimmed) {
                     if (/^(https?:\/\/|\/|images\/)/i.test(trimmed)) {
                        imgSrc = trimmed;
                     } else {
                       imgSrc = "images/" + trimmed;
                       }
                  }

                  const hasStockCount = product.stockQuantity !== undefined && product.stockQuantity !== null;
                  const initialStock =  hasStockCount ? Number(product.stockQuantity) : null;

                  let remainingStock = initialStock;
                  let outOfStock = hasStockCount && remainingStock <= 0;
                  let inCartQty = 0;

                  const card = document.createElement("div");
	             card.className = "product-card";		
                  const title = document.createElement("h3");         
                     title.textContent = name;
                  card.appendChild(title);

                  if (imgSrc) {
                     const img = document.createElement("img");
                        img.src = imgSrc;
                        img.alt = name;
                        img.style.maxWidth = "180px";
                        img.style.display = "block";
                        img.onerror = function () {
                           const imgError = document.createElement("p");
                           imgError.textContent = "Image failed to load: " + imgSrc;
                           img.replaceWith(imgError);
                        };

                     card.appendChild(img);
                  }

                  const priceLine = document.createElement("p");
                     priceLine.textContent = "Price: $" + price;
                     card.appendChild(priceLine);

                  if (product.description) {
                     const descLine = document.createElement("p");
                        descLine.textContent = product.description;
                        card.appendChild(descLine);
                  }

                  if (product.category) {
                     const catLine = document.createElement("p");
                        catLine.textContent = "Category: " + product.category;
                        card.appendChild(catLine);
                  }

                  let stockLine = null;

                  if (hasStockCount) {
                     stockLine = document.createElement("p");
                        stockLine.textContent = "In stock: " + remainingStock;
                        card.appendChild(stockLine);
                  }

                  const cartQtyLine = document.createElement("p");
                     cartQtyLine.textContent = "In cart: 0";
                     card.appendChild(cartQtyLine);

                  const addBtn = document.createElement("button");
                     addBtn.type = "button";
                     addBtn.textContent = outOfStock ? "Out of Stock" : "Add to Cart";
                     addBtn.disabled = outOfStock;

                  const removeBtn = document.createElement("button");
                     removeBtn.type = "button";
                     removeBtn.textContent = "Remove from Cart";
                     removeBtn.disabled = true;
                     removeBtn.style.marginLeft = "8px";

                  function syncCardButtons() {
                     if (hasStockCount) {
                        outOfStock = remainingStock <= 0;
                        addBtn.textContent = outOfStock ? "Out of Stock" : "Add to Cart";
                        addBtn.disabled = outOfStock;
                     } else {
                          addBtn.disabled = false;
                       }

                     removeBtn.disabled = inCartQty <= 0;
                  }

                  function setInitialCartQty(qty) {
                     inCartQty = Math.max(0, Number(qty) || 0);
                        cartQtyLine.textContent =  "In cart: " + inCartQty;

                     if (hasStockCount) {
                        remainingStock = Math.max(0, initialStock - inCartQty);

                        if (stockLine) {
                           stockLine.textContent = "In stock: " + remainingStock;
                        }
                     }

                     syncCardButtons();
                  }

                  function updateCart(action) {
                     if (!productId) {
                     return;
                  }

                  const body = new URLSearchParams();
                     body.append("productId", String(productId));
                     body.append("action", action);
                
                  addBtn.disabled = true;
                  removeBtn.disabled = true;

                  fetch("addToCart.php", {
                     method: "POST",
                     headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                     },                    
                     body: body.toString()
                  })
                  .then(response => {
                     if (!response.ok) {
                     throw new Error("HTTP status " + response.status);
                     }

                     return response.json();
                  })
                  .then(result => {
                     const cartStatus = document.getElementById("cartStatus");

                     if (!result.success) {
                        if (cartStatus) {
                           cartStatus.textContent = result.message || "Could not update cart.";
                        }

                        return;
                     }

                     inCartQty = Number(result.quantity ?? 0);
                     cartQtyLine.textContent = "In cart: " + inCartQty;
                    
                     if (hasStockCount) {
                        remainingStock = typeof result.remainingStock === "number" ? result.remainingStock : (action === "add"? Math.max(0, remainingStock - 1) : remainingStock + 1);

                        if (stockLine) {
                           stockLine.textContent = "In stock: " + remainingStock;
                        }
                     }

                     if (cartStatus) {
                        const verb = action === "add" ? "Added" : "Removed";
                        const totalCount = Number(result.cartCount ?? 0);
                        cartStatus.textContent = verb + ' "' + name + '" (Qty: ' + inCartQty + "). Total items in cart: " + totalCount;
                     }
                  })
                  .catch(error => {
                     console.error(error);
               
                     const cartStatus = document.getElementById("cartStatus");

                     if (cartStatus) {
                        cartStatus.textContent = "Error updating cart.";
                     }
                  })
                  .finally(() => {
                     syncCardButtons();
                  });
               }

               addBtn.addEventListener("click", () => {
                  if (!outOfStock) {
                     updateCart("add");
                  }
               });

               removeBtn.addEventListener("click", () => {
                  if (inCartQty > 0) {
                     updateCart("remove");
                  }
               });

               if (productId > 0) {
                  cardMap.set(productId, {setInitialCartQty});
               }

               card.appendChild(addBtn);
               card.appendChild(removeBtn);
               card.appendChild(document.createElement("hr"));

               listEl.appendChild(card);
            });

            fetch("getCart.php")
            .then(res => res.ok ? res.json() : [])
            .then(cartItems => {
               if (!Array.isArray(cartItems) || cartItems.length === 0) {
               return;
               }

               const counts = new Map();

               cartItems.forEach(item => {
                  const id = Number(item.productID || item.id || 0);

                  if (id > 0) {
                     counts.set(id, (counts.get(id) || 0) + 1);
                  }
               });

               counts.forEach((qty, id) => {
                  const entry = cardMap.get(id);

                  if (entry) {
                     entry.setInitialCartQty(qty);
                  }
               });

               const cartStatus = document.getElementById("cartStatus");

               if (cartStatus) {
                  cartStatus.textContent = "Total items in cart: " + cartItems.length;
               }
            })
            .catch(() => {});
            })
            .catch(error => {
               console.error(error);

               const statusEl = document.getElementById("statusMessage");

               if (statusEl) {
                  statusEl.textContent =
                  "Unable to load products.";
               }
            });
         </script>
      </body>
   </html>
