<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

// Fetch user's orders
$select_orders = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id'") or die('query failed');
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Orders | Hemen Flowers</title>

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

      /* === ORDERS SECTION === */
      .orders-container {
         max-width: 1100px;
         margin: 80px auto 100px;
         padding: 0 20px;
      }
      .orders-title {
         font-family: 'Playfair Display', serif;
         font-size: 2.8rem;
         color: #6a5acd;
         text-align: center;
         margin-bottom: 50px;
      }

      .orders-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 30px;
         justify-items: center;
      }

      .order-card {
         background: #fff;
         border-radius: 18px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.12);
         padding: 30px;
         width: 100%;
         max-width: 380px;
         text-align: center;
         transition: transform 0.3s, box-shadow 0.3s;
      }
      .order-card:hover {
         transform: translateY(-6px);
         box-shadow: 0 16px 40px rgba(106, 90, 205, 0.18), 0 10px 20px rgba(0,0,0,0.10);
      }

      .order-card h3 {
         font-family: 'Playfair Display', serif;
         font-size: 1.8rem;
         color: #6a5acd;
         margin-bottom: 15px;
      }

      .order-info p {
         font-size: 1.1rem;
         color: #555;
         margin-bottom: 10px;
         padding: 6px 0;
         border-bottom: 1px solid #eee;
      }
      .order-info p span {
         color: #333;
         font-weight: 500;
      }

      .payment-status {
         font-weight: bold;
         font-size: 1.1rem;
         margin-top: 15px;
         padding-top: 15px;
         border-top: 1px solid #eee;
      }
      .payment-status.pending {
         color: tomato;
      }
      .payment-status.completed {
         color: green;
      }

      /* Empty State */
      .empty-orders {
         text-align: center;
         font-size: 1.4rem;
         color: #777;
         margin: 80px 0;
         font-style: italic;
      }
      .empty-orders i {
         font-size: 3rem;
         color: #ccc;
         margin-bottom: 15px;
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Hero Banner -->
<section class="hero-banner">
   <div class="content">
      <h1>My Orders</h1>
      <p><a href="home.php">Home</a> / Orders</p>
   </div>
</section>

<!-- Orders -->
<section class="orders-container">
   <h2 class="orders-title">Your Placed Orders</h2>

   <?php if (mysqli_num_rows($select_orders) > 0): ?>
   <div class="orders-grid">
      <?php while ($fetch_order = mysqli_fetch_assoc($select_orders)): ?>
      <div class="order-card">
         <h3>Order #<?php echo substr($fetch_order['id'], 0, 8); ?></h3>
         <div class="order-info">
            <p>Placed on: <span><?php echo $fetch_order['placed_on']; ?></span></p>
            <p>Name: <span><?php echo $fetch_order['name']; ?></span></p>
            <p>Phone: <span><?php echo $fetch_order['number']; ?></span></p>
            <p>Email: <span><?php echo $fetch_order['email']; ?></span></p>
            <p>Method: <span><?php echo ucfirst($fetch_order['method']); ?></span></p>
            <p>Total: <span>$<?php echo $fetch_order['total_price']; ?>/-</span></p>
            <div class="payment-status <?php echo $fetch_order['payment_status'] == 'pending' ? 'pending' : 'completed'; ?>">
               Status: <?php echo ucfirst($fetch_order['payment_status']); ?>
            </div>
         </div>
      </div>
      <?php endwhile; ?>
   </div>
   <?php else: ?>
   <div class="empty-orders">
      <i class="fas fa-box-open"></i>
      <p>No orders placed yet.</p>
      <a href="shop.php" class="btn" style="display:inline-block; margin-top:15px; padding:10px 25px; background:#6a5acd; color:white; border-radius:50px; text-decoration:none;">Start Shopping</a>
   </div>
   <?php endif; ?>
</section>

<?php @include 'footer.php'; ?>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
   <i class="fas fa-arrow-up"></i>
</div>

<script>
   // Back to Top Button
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