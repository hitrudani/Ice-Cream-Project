<?php
if (isset($_POST['add_to_cart'])) {
   if ($user_id != '') {
      $id = unique_id(); // Use this only if your DB doesn't auto-increment
      $product_id = $_POST['product_id'];
      // $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);
      
      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);

      // --- CRITICAL FIX: Verify against CART table ---
      $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ? AND product_id = ?");
      $verify_cart->execute([$user_id, $product_id]);

      if ($verify_cart->rowCount() > 0) {
         // This stops the code immediately if the product is found
         $warning_msg[] = 'Product already exists in your cart!';
      } else {
         // Only if the product is NOT found, we get the price and insert
         $select_price = $conn->prepare("SELECT price FROM `products` WHERE id = ? LIMIT 1");
         $select_price->execute([$product_id]);
         $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

         if ($select_price->rowCount() > 0) {
            $id = unique_id(); // Use this only if your DB doesn't auto-increment
            $insert_cart = $conn->prepare("INSERT INTO `cart` (id, user_id, product_id, price, qty) VALUES (?, ?, ?, ?, ?)");
            $insert_cart->execute([$id, $user_id, $product_id, $fetch_price['price'], $qty]);
            $success_msg[] = 'Added to cart successfully!';
         }
      }
   } else {
      $warning_msg[] = 'Please login first';
   }
}
?>
