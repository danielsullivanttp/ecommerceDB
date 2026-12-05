<?php

   require_once __DIR__ . '/vendor/autoload.php';
   require_once __DIR__ . '/config.php';

   function sendOrderNotification($customerName, $customerEmail, $orderId, $orderTotal) {
      try {
         var_dump(getenv("RESEND_API_KEY"));
         exit(); 
         $resend = Resend::client(getenv("RESEND_API_KEY"));

         $html = "<h2>New Order Received</h2>
                  <p><strong>Order ID:</strong> {$orderId}</p>
                  <p><strong>Customer Name:</strong> {$customerName}</p>
                  <p><strong>Customer Email:</strong> {$customerEmail}</p>
                  <p><strong>Order Total:</strong> $" . number_format($orderTotal, 2) . "</p>
                 ";

        return $resend->emails->send(['from' => 'onboarding@resend.dev', 'to' => ['daniel.sullivan.ttp@gmail.com'], 'subject' => "New Order #{$orderId}", 'html' => $html]);
      } catch (Exception $e) {
           return $e->getMessage();
        }
   }

   function sendCustomerConfirmation($customerName, $customerEmail, $orderId, $orderTotal) {
      try {
         var_dump(getenv("RESEND_API_KEY"));
         exit(); 
         $resend = Resend::client(getenv("RESEND_API_KEY"));

         $html = "<h2>Order Confirmation</h2>
                  <p>Thank you for your order, {$customerName}.</p>
                  <p><strong>Order ID:</strong> {$orderId}</p>
                  <p><strong>Order Total:</strong> $" . number_format($orderTotal, 2) . "</p>
                  <p>Your order has been received and is being processed.</p>
                 ";

         return $resend->emails->send(['from' => 'onboarding@resend.dev', 'to' => [$customerEmail], 'subject' => "Order Confirmation #{$orderId}", 'html' => $html]);
      } catch (Exception $e) {
           return $e->getMessage();
        }
   }

