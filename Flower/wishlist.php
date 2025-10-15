<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = 1;

    $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if (mysqli_num_rows($check_cart) > 0) {
        $message[] = 'Already added to cart';
    } else {
        $check_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        if (mysqli_num_rows($check_wishlist) > 0) {
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }
        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'Product added to cart';
    }
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE id = '$delete_id'") or die('query failed');
    header('location:wishlist.php');
}

if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
    header('location:wishlist.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Wishlist | Hemen Flowers</title>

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

      /* === WISHLIST SECTION === */
      .wishlist-container {
         max-width: 1300px;
         margin: 60px auto 100px;
         padding: 0 20px;
      }
      .wishlist-title {
         font-family: 'Playfair Display', serif;
         font-size: 2.8rem;
         color: #6a5acd;
         text-align: center;
         margin-bottom: 50px;
      }

      .products-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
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
         max-width: 320px;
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
      .btn-add {
         background: #6a5acd;
         color: #fff;
         border: none;
         padding: 10px;
         border-radius: 8px;
         font-weight: bold;
         cursor: pointer;
         transition: 0.3s;
      }
      .btn-add:hover {
         background: #5a49b5;
      }

      /* Empty State */
      .empty-wishlist {
         text-align: center;
         font-size: 1.4rem;
         color: #777;
         margin: 80px 0;
         font-style: italic;
      }
      .empty-wishlist i {
         font-size: 3rem;
         color: #ccc;
         margin-bottom: 15px;
      }

      /* Total & Actions */
      .wishlist-summary {
         text-align: center;
         margin-top: 60px;
         padding: 0 20px;
      }
      .wishlist-summary .total {
         font-size: 1.5rem;
         color: #333;
         margin-bottom: 20px;
      }
      .wishlist-summary .total span {
         color: #6a5acd;
         font-weight: bold;
      }
      .wishlist-summary .btn {
         display: inline-block;
         padding: 12px 30px;
         margin: 0 10px;
         border-radius: 50px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
         font-size: 1.1rem;
      }
      .wishlist-summary .btn.continue {
         background: #6a5acd;
         color: #fff;
      }
      .wishlist-summary .btn.continue:hover {
         background: #5a49b5;
         transform: translateY(-2px);
      }
      .wishlist-summary .btn.clear {
         background: #e74c3c;
         color: #fff;
      }
      .wishlist-summary .btn.clear:hover {
         background: #c0392b;
      }
      .wishlist-summary .btn.clear.disabled {
         background: #ccc;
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
         .wishlist-summary .btn {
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
      <h1>Your Wishlist</h1>
      <p><a href="home.php">Home</a> / Wishlist</p>
   </div>
</section>

<!-- Wishlist -->
<section class="wishlist-container">
   <h2 class="wishlist-title">Your Special Picks</h2>

   <?php
   $grand_total = 0;
   $select_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');

   if (mysqli_num_rows($select_wishlist) > 0) {
   ?>
   <div class="products-grid">
      <?php
      while ($fetch_wishlist = mysqli_fetch_assoc($select_wishlist)) {
         $grand_total += $fetch_wishlist['price'];
      ?>
      <div class="product-card">
         <img src="uploaded_img/<?php echo $fetch_wishlist['image']; ?>" alt="<?php echo $fetch_wishlist['name']; ?>">
         <div class="product-info">
            <div class="name"><?php echo $fetch_wishlist['name']; ?></div>
            <div class="price">$<?php echo $fetch_wishlist['price']; ?>/-</div>
            <div class="product-actions">
               <form action="" method="POST">
                  <input type="hidden" name="product_id" value="<?php echo $fetch_wishlist['pid']; ?>">
                  <input type="hidden" name="product_name" value="<?php echo $fetch_wishlist['name']; ?>">
                  <input type="hidden" name="product_price" value="<?php echo $fetch_wishlist['price']; ?>">
                  <input type="hidden" name="product_image" value="<?php echo $fetch_wishlist['image']; ?>">
                  <button type="submit" name="add_to_cart" class="btn-add">Add to Cart</button>
               </form>
               <a href="wishlist.php?delete=<?php echo $fetch_wishlist['id']; ?>" 
                  class="btn-remove" 
                  onclick="return confirm('Delete this from wishlist?');">
                  Remove
               </a>
            </div>
         </div>
      </div>
      <?php } ?>
   </div>

   <div class="wishlist-summary">
      <p class="total">Grand Total: <span>$<?php echo $grand_total; ?>/-</span></p>
      <a href="shop.php" class="btn continue">Continue Shopping</a>
      <a href="wishlist.php?delete_all" 
         class="btn clear <?php echo ($grand_total > 0) ? '' : 'disabled'; ?>" 
         onclick="return confirm('Delete all from wishlist?');">
         Clear Wishlist
      </a>
   </div>

   <?php
   } else {
   ?>
   <div class="empty-wishlist">
      <i class="fas fa-heart-broken"></i>
      <p>Your wishlist is empty</p>
      <a href="shop.php" class="btn" style="display:inline-block; margin-top:15px; padding:10px 25px; background:#6a5acd; color:white; border-radius:50px; text-decoration:none;">Browse Products</a>
   </div>
   <?php } ?>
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