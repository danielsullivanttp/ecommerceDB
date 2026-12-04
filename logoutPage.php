<?php

   session_start();
?>
<!DOCTYPE>
   <html>
      <body>
         <?php

            session_unset();

            session_destroy();

            header("Location: login.html");
         
            exit();
         ?>
      </body>
   </html>