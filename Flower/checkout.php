<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_POST['order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street'].', '. $_POST['city'].', '. $_POST['country'].' - '. $_POST['pin_code']);
    $placed_on = date('d-M-Y');

    $cart_total = 0;
    $cart_products[] = '';

    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ') ';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }

    $total_products = implode(', ', $cart_products);

    $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('query failed');

    if ($cart_total == 0) {
        $message[] = 'Your cart is empty!';
    } elseif (mysqli_num_rows($order_query) > 0) {
        $message[] = 'Order placed already!';
    } else {
        mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on')") or die('query failed');
        mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        $message[] = 'Order placed successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout | Hemen Flowers</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Reset & Base */
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
      }
      body {
         font-family: 'Lato', sans-serif;
         color: #333;
         background: #f8f7fc;
         line-height: 1.8;
      }

      /* === HERO BANNER === */
      .hero-banner {
         height: 80vh;
         background-image: url('./flower_shop/melkamu.Jpg');
         background-size: cover;
         background-position: center;
         background-repeat: no-repeat;
         display: flex;
         align-items: center;
         justify-content: center;
         text-align: center;
         position: relative;
         overflow: hidden;
      }
      .hero-banner::before {
         content: '';
         position: absolute;
         inset: 0;
         background: rgba(0, 0, 0, 0.5);
         z-index: 0;
      }
      .hero-banner .content {
         z-index: 1;
         max-width: 700px;
         color: white;
         padding: 0 20px;
      }
      .hero-banner h1 {
         font-family: 'Playfair Display', serif;
         font-size: 3rem;
         color: white;
         margin-bottom: 15px;
         font-weight: 700;
         text-shadow: 0 2px 6px rgba(0,0,0,0.4);
      }
      .hero-banner p {
         font-size: 1.3rem;
         color: #f0f0f0;
         margin-bottom: 15px;
      }
      .hero-banner p a {
         color: #fff;
         text-decoration: underline;
         font-weight: 500;
      }
      .hero-banner p a:hover {
         color: #e6e6ff;
      }

      /* === CHECKOUT CONTAINER === */
      .checkout-container {
         max-width: 1100px;
         margin: 80px auto 100px;
         padding: 0 20px;
      }

      /* === ORDER SUMMARY CARD === */
      .order-summary {
         background: #fff;
         border-radius: 18px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.12);
         padding: 30px;
         margin-bottom: 40px;
         text-align: center;
      }
      .order-summary h3 {
         font-family: 'Playfair Display', serif;
         font-size: 2rem;
         color: #6a5acd;
         margin-bottom: 20px;
      }
      .order-summary p {
         font-size: 1.15rem;
         color: #333;
         margin-bottom: 10px;
         padding: 6px 0;
         border-bottom: 1px solid #eee;
      }
      .order-summary p span {
         color: #6a5acd;
         font-weight: bold;
      }
      .order-summary .empty {
         font-size: 1.2rem;
         color: #777;
         font-style: italic;
      }
      .order-summary .grand-total {
         font-size: 1.5rem;
         color: #2f2a44;
         margin-top: 20px;
         padding-top: 20px;
         border-top: 1px solid #eee;
         font-weight: 600;
      }
      .order-summary .grand-total span {
         color: #6a5acd;
      }

      /* === CHECKOUT FORM === */
      .checkout-form {
         background: #fff;
         border-radius: 18px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.12);
         padding: 40px;
      }
      .checkout-form h3 {
         font-family: 'Playfair Display', serif;
         font-size: 2.2rem;
         color: #6a5acd;
         text-align: center;
         margin-bottom: 30px;
      }

      .form-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 25px;
      }
      .input-box {
         display: flex;
         flex-direction: column;
      }
      .input-box label {
         font-size: 1.1rem;
         color: #555;
         margin-bottom: 8px;
         font-weight: 500;
      }
      .input-box input,
      .input-box select {
         width: 100%;
         padding: 12px 15px;
         font-size: 1rem;
         color: #333;
         border: 1px solid #ddd;
         border-radius: 8px;
         outline: none;
         transition: 0.3s;
      }
      .input-box input:focus,
      .input-box select:focus {
         border-color: #6a5acd;
         box-shadow: 0 0 0 3px rgba(106, 90, 205, 0.1);
      }

      .submit-btn {
         display: block;
         width: 100%;
         padding: 14px;
         background: #6a5acd;
         color: #fff;
         border: none;
         border-radius: 8px;
         font-size: 1.2rem;
         font-weight: bold;
         margin-top: 30px;
         cursor: pointer;
         transition: 0.3s;
      }
      .submit-btn:hover {
         background: #5a49b5;
         transform: translateY(-2px);
      }

      /* Back to Top Button */
      .back-to-top {
         position: fixed;
         bottom: 35px;
         right: 35px;
         width: 60px;
         height: 60px;
         background: #6a5acd;
         color: white;
         border-radius: 50%;
         text-align: center;
         line-height: 60px;
         font-size: 1.7rem;
         box-shadow: 0 6px 20px rgba(106, 90, 205, 0.4);
         cursor: pointer;
         opacity: 0;
         visibility: hidden;
         transition: all 0.4s ease;
         z-index: 999;
      }
      .back-to-top.show {
         opacity: 1;
         visibility: visible;
      }
      .back-to-top:hover {
         background: #5a49b5;
         transform: scale(1.1);
      }

      /* Responsive */
      @media (max-width: 768px) {
         .hero-banner h1 {
            font-size: 2.5rem;
         }
         .hero-banner p {
            font-size: 1.1rem;
         }
         .checkout-form h3 {
            font-size: 2rem;
         }
         .form-grid {
            grid-template-columns: 1fr;
         }
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Hero Banner -->
<section class="hero-banner">
   <div class="content">
      <h1>Checkout Your Order</h1>
      <p><a href="home.php">Home</a> / Checkout</p>
   </div>
</section>

<!-- Checkout -->
<section class="checkout-container">
   <?php
   $grand_total = 0;
   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   ?>

   <!-- Order Summary -->
   <div class="order-summary">
      <h3>Your Order</h3>
      <?php
      if (mysqli_num_rows($select_cart) > 0) {
         while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
            $total_price = $fetch_cart['price'] * $fetch_cart['quantity'];
            $grand_total += $total_price;
      ?>
      <p>
         <?php echo $fetch_cart['name']; ?>
         <span>($<?php echo $fetch_cart['price']; ?>/- × <?php echo $fetch_cart['quantity']; ?>)</span>
      </p>
      <?php
         }
      } else {
         echo '<p class="empty">Your cart is empty</p>';
      }
      ?>
      <div class="grand-total">Grand Total: <span>$<?php echo $grand_total; ?>/-</span></div>
   </div>

   <!-- Checkout Form -->
   <div class="checkout-form">
      <h3>Shipping Details</h3>
      <form action="" method="POST">
         <div class="form-grid">
            <div class="input-box">
               <label>Your Name</label>
               <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="input-box">
               <label>Your Number</label>
               <input type="number" name="number" placeholder="Enter your number" required>
            </div>
            <div class="input-box">
               <label>Your Email</label>
               <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-box">
               <label>Payment Method</label>
               <select name="method" required>
                  <option value="cash on delivery">Cash on Delivery</option>
                  <option value="credit card">Credit Card</option>
                  <option value="paypal">PayPal</option>
                  <option value="paytm">Paytm</option>
               </select>
            </div>
            <div class="input-box">
               <label>Flat No.</label>
               <input type="text" name="flat" placeholder="e.g. Flat No." required>
            </div>
            <div class="input-box">
               <label>Street Name</label>
               <input type="text" name="street" placeholder="e.g. Street Name" required>
            </div>
            <div class="input-box">
               <label>City</label>
               <input type="text" name="city" placeholder="e.g. Mumbai" required>
            </div>
            <div class="input-box">
               <label>State</label>
               <input type="text" name="state" placeholder="e.g. Maharashtra" required>
            </div>
            <div class="input-box">
               <label>Country</label>
               <input type="text" name="country" placeholder="e.g. India" required>
            </div>
            <div class="input-box">
               <label>Pin Code</label>
               <input type="number" name="pin_code" placeholder="e.g. 123456" required>
            </div>
         </div>
         <button type="submit" name="order" class="submit-btn">Place Order Now</button>
      </form>
   </div>
</section>

<?php @include 'footer.php'; ?>

<!-- Back to Top -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
   <i class="fas fa-arrow-up"></i>
</div>

<script>
   const backToTopButton = document.getElementById("backToTop");
   window.onscroll = function () {
      if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
         backToTopButton.classList.add("show");
      } else {
         backToTopButton.classList.remove("show");
      }
   };

   function topFunction() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
   }
</script>

</body>
</html>