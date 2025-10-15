<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
    header('location:cart.php');
}

if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    header('location:cart.php');
}

if (isset($_POST['update_quantity'])) {
    $cart_id = $_POST['cart_id'];
    $cart_quantity = $_POST['cart_quantity'];
    mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id'") or die('query failed');
    $message[] = 'Cart quantity updated!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Hemen Flowers | Cart</title>	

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

      /* === HERO BANNER (Same as home.php) === */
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

      /* === CART SECTION === */
      .cart-container {
         max-width: 1300px;
         margin: 80px auto 100px;
         padding: 0 20px;
      }
      .cart-title {
         font-family: 'Playfair Display', serif;
         font-size: 2.8rem;
         color: #6a5acd;
         text-align: center;
         margin-bottom: 50px;
      }

      .products-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 30px;
         justify-items: center;
      }

      .product-card {
         background: #fff;
         border-radius: 16px;
         overflow: hidden;
         box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
         transition: transform 0.3s, box-shadow 0.3s;
         width: 100%;
         max-width: 350px;
         text-align: center;
      }
      .product-card:hover {
         transform: translateY(-8px);
         box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
      }

      .product-card img {
         width: 100%;
         height: 180px;
         object-fit: cover;
         border-bottom: 1px solid #eee;
      }

      .product-info {
         padding: 20px;
      }
      .product-info .name {
         font-size: 1.2rem;
         font-weight: 600;
         color: #333;
         margin-bottom: 10px;
      }
      .product-info .price {
         font-size: 1.3rem;
         color: #6a5acd;
         font-weight: 600;
         margin-bottom: 15px;
      }

      /* Quantity Form */
      .quantity-form {
         display: flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         margin-bottom: 15px;
      }
      .quantity-form input[type="number"] {
         width: 60px;
         padding: 8px;
         border: 1px solid #ddd;
         border-radius: 6px;
         text-align: center;
         font-size: 1rem;
      }
      .quantity-form button {
         padding: 6px 12px;
         background: #6a5acd;
         color: #fff;
         border: none;
         border-radius: 6px;
         cursor: pointer;
         font-size: 0.95rem;
         transition: 0.3s;
      }
      .quantity-form button:hover {
         background: #5a49b5;
      }

      /* Subtotal */
      .product-info .sub-total {
         font-size: 1.15rem;
         color: #2f2a44;
         margin-top: 10px;
         padding-top: 10px;
         border-top: 1px solid #eee;
      }
      .product-info .sub-total span {
         color: #6a5acd;
         font-weight: bold;
      }

      /* Actions */
      .product-actions {
         display: flex;
         flex-direction: column;
         gap: 10px;
      }
      .btn-remove {
         background: #e74c3c;
         color: #fff;
         border: none;
         padding: 8px;
         border-radius: 8px;
         font-size: 0.95rem;
         cursor: pointer;
         transition: 0.3s;
      }
      .btn-remove:hover {
         background: #c0392b;
      }
      .btn-view {
         background: #6a5acd;
         color: #fff;
         border: none;
         padding: 10px;
         border-radius: 8px;
         font-weight: bold;
         cursor: pointer;
         transition: 0.3s;
      }
      .btn-view:hover {
         background: #5a49b5;
      }

      /* Empty Cart */
      .empty-cart {
         text-align: center;
         font-size: 1.4rem;
         color: #777;
         margin: 80px 0;
         font-style: italic;
      }
      .empty-cart i {
         font-size: 3rem;
         color: #ccc;
         margin-bottom: 15px;
      }

      /* Cart Summary */
      .cart-summary {
         text-align: center;
         margin-top: 60px;
         padding: 0 20px;
      }
      .cart-summary .total {
         font-size: 1.5rem;
         color: #333;
         margin-bottom: 20px;
      }
      .cart-summary .total span {
         color: #6a5acd;
         font-weight: bold;
      }
      .cart-summary .btn {
         display: inline-block;
         padding: 12px 30px;
         margin: 0 10px;
         border-radius: 50px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
         font-size: 1.1rem;
      }
      .cart-summary .btn.continue {
         background: #6a5acd;
         color: #fff;
      }
      .cart-summary .btn.continue:hover {
         background: #5a49b5;
         transform: translateY(-2px);
      }
      .cart-summary .btn.checkout {
         background: #e84393;
         color: #fff;
      }
      .cart-summary .btn.checkout:hover {
         background: #c2185b;
         transform: translateY(-2px);
      }
      .cart-summary .btn.disabled {
         background: #ccc;
         color: #777;
         cursor: not-allowed;
         pointer-events: none;
      }

      /* Responsive */
      @media (max-width: 768px) {
         .hero-banner h1 {
            font-size: 2.5rem;
         }
         .hero-banner p {
            font-size: 1.1rem;
         }
         .cart-summary .btn {
            display: block;
            width: 80%;
            margin: 10px auto;
         }
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Hero Banner -->
<section class="hero-banner">
   <div class="content">
      <h1>Your Shopping Cart</h1>
      <p><a href="home.php">Home</a> / Cart</p>
   </div>
</section>

<!-- Shopping Cart -->
<section class="cart-container">
   <h2 class="cart-title">Your Selected Items</h2>

   <?php
   $grand_total = 0;
   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');

   if (mysqli_num_rows($select_cart) > 0) {
   ?>
   <div class="products-grid">
      <?php
      while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
         $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
         $grand_total += $sub_total;
      ?>
      <div class="product-card">
         <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="<?php echo $fetch_cart['name']; ?>">
         <div class="product-info">
            <div class="name"><?php echo $fetch_cart['name']; ?></div>
            <div class="price">$<?php echo $fetch_cart['price']; ?>/-</div>

            <form action="" method="post" class="quantity-form">
               <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
               <input type="number" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>" min="1" max="99">
               <button type="submit" name="update_quantity">Update</button>
            </form>

            <div class="sub-total">Sub-total: <span>$<?php echo $sub_total; ?>/-</span></div>

            <div class="product-actions">
               <a href="view_page.php?pid=<?php echo $fetch_cart['pid']; ?>" class="btn-view">View Item</a>
               <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="btn-remove" onclick="return confirm('Delete this from cart?');">Remove</a>
            </div>
         </div>
      </div>
      <?php } ?>
   </div>

   <div class="cart-summary">
      <p class="total">Grand Total: <span>$<?php echo $grand_total; ?>/-</span></p>
      <a href="shop.php" class="btn continue">Continue Shopping</a>
      <a href="checkout.php" class="btn checkout <?php echo ($grand_total > 0) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
   </div>

   <?php
   } else {
   ?>
   <div class="empty-cart">
      <i class="fas fa-shopping-cart"></i>
      <p>Your cart is empty</p>
      <a href="shop.php" class="btn" style="display:inline-block; margin-top:15px; padding:10px 25px; background:#6a5acd; color:white; border-radius:50px; text-decoration:none;">Start Shopping</a>
   </div>
   <?php } ?>

   <div class="more-btn" style="text-align:center; margin-top:40px;">
      <a href="cart.php?delete_all" 
         class="btn" 
         style="background:#e74c3c; color:white; padding:10px 25px; border-radius:8px; font-weight:bold;"
         onclick="return confirm('Delete all from cart?');"
         <?php if($grand_total <= 0) echo 'style="pointer-events:none; opacity:0.6;"'; ?>>
         Clear Cart
      </a>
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