<!DOCTYPE html>
   <html>
      <head>
         <title>ecommerceDB</title>
      </head>
      <body>
         <?php
           
            $servername = "ecommercedb-45jp4t.db.enzonic.com";
            $username = "u_0cjalcz1ji.ecommercedb-45jp4t";
            $password = getenv('DB_PASSWORD');
            $dbname = "main";
            $port = 3306;
   
            $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
           
            if (!$conn) {
               die("Connection failed: " . mysqli_connect_error());
            }
	       
            mysqli_query($conn, "DROP DATABASE IF EXISTS ecommerceDB");  
             
            $sql = "CREATE DATABASE ecommerceDB";
               
            if (mysqli_query($conn, $sql)) {
               echo "Database created successfully<br>";
            } else {
                 echo "Error creating database: " . mysqli_error($conn);
              }

            mysqli_select_db($conn, "ecommerceDB");                      

            $sql = "CREATE TABLE Product(
      	                            productID INT AUTO_INCREMENT PRIMARY KEY,
      	                            productName VARCHAR(100) NOT NULL,
      			            description TEXT,
      				    price DECIMAL(10,2) NOT NULL,
      				    stockQuantity INT NOT NULL,
      			            imageURL VARCHAR(255),
      		   	            category VARCHAR(50) NOT NULL DEFAULT 'uncategorized'
                   )";
            
            if(mysqli_query($conn,$sql)) {      
               echo "Product table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
              } 
   
            $sql = "CREATE TABLE Users(
	                            userID INT AUTO_INCREMENT PRIMARY KEY,
    	                            username VARCHAR(50) NOT NULL,
                                    email VARCHAR(75) NOT NULL UNIQUE,
                                    password VARCHAR(50) NOT NULL,
                                    role VARCHAR(20) NOT NULL
                   )";
            
            if(mysqli_query($conn,$sql)) { 
               echo "Users table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
            }
                
            mysqli_query($conn, "INSERT INTO Users(username,email, password, role) VALUES(
                                                                                      'admin',
                                                                                      'admin@example.com',
                                                                                      'admin123',
			          					              'admin'
                                                                                   )");

            echo "Default user admin created.<br>";                            
 
	    $sql = "CREATE TABLE Customer(
                                     customerID INT AUTO_INCREMENT PRIMARY KEY,
                                     userID INT NOT NULL UNIQUE,
                                     address TEXT NOT NULL,
                                     city VARCHAR(50) NOT NULL,
                                     state CHAR(2) NOT NULL,
                                     zipCode VARCHAR(10) NOT NULL,
	   	                     CONSTRAINT fk_customer_user
                                     FOREIGN KEY (userID)
                                     REFERENCES Users(userID)           	                                                              
                                 )";
            if(mysqli_query($conn,$sql)) {
               echo "Customer table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
              }
   
            $sql = "CREATE TABLE Purchase(
                                    purchaseID INT AUTO_INCREMENT PRIMARY KEY,
                                    purchaseDate DATE NOT NULL,
                                    subTotal DECIMAL(10,2) NOT NULL,
                                    tax DECIMAL(10,2) NOT NULL,
                                    total DECIMAL(10,2) NOT NULL,
                                    status VARCHAR(30) NOT NULL,
				    customerID INT NOT NULL,
                                    CONSTRAINT fk_Purchase_customer
                                    FOREIGN KEY (customerID)
                                    REFERENCES Customer(customerID)	
                                 )";
                   
            if(mysqli_query($conn,$sql)) {
               echo "Purchase table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
              }
   
            $sql = "CREATE TABLE PurchaseItem(
                                    purchaseItemID INT AUTO_INCREMENT PRIMARY KEY,
                                    quantity INT NOT NULL,
                                    unitPrice DECIMAL(10,2) NOT NULL,
                                    productID INT NOT NULL,
		                    purchaseID INT NOT NULL,
                                    CONSTRAINT fk_purchase_product
                                    FOREIGN KEY (productID)
                                    REFERENCES Product(productID),
                                    CONSTRAINT fk_purchase_purchaseItem
                                    FOREIGN KEY (purchaseID)
 			  	    REFERENCES Purchase(purchaseID)  
                                  )";
                    
            if(mysqli_query($conn,$sql)) {
               echo "PurchaseItem table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
              }

            $sql = "CREATE TABLE EmailNotification(
                                    emailID INT AUTO_INCREMENT PRIMARY KEY,
                                    dateSent DATE NOT NULL,
                                    status VARCHAR(50) NOT NULL,
                                    userID INT NOT NULL,
                                    purchaseID INT NOT NULL,
	                            CONSTRAINT fk_email_user
                                    FOREIGN KEY (userID)
                                    REFERENCES Users(userID),
                                    CONSTRAINT fk_purchase_emailNotification
                                    FOREIGN KEY (purchaseID)
                                    REFERENCES Purchase(purchaseID) 
                                 )";
            if(mysqli_query($conn,$sql)) {
               echo "EmailNotification table created successfully.<br>";
            } else {
                 echo mysqli_error($conn);
              }
             
            mysqli_close($conn);
         ?>		
      </body>
   </html>