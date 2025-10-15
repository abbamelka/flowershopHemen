<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $check_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
    $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if (mysqli_num_rows($check_wishlist) > 0) {
        $message[] = 'Already in wishlist';
    } elseif (mysqli_num_rows($check_cart) > 0) {
        $message[] = 'Already in cart';
    } else {
        mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
        $message[] = 'Product added to wishlist';
    }
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if (mysqli_num_rows($check_cart) > 0) {
        $message[] = 'Already in cart';
    } else {
        $check_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        if (mysqli_num_rows($check_wishlist) > 0) {
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }
        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'Product added to cart';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Details | Bloom & Petal</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
         color: #222;
         background: #f8f7fc;
         line-height: 1.8;
      }

      /* === HERO BANNER (Same as home.php) === */
      .heading {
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

      .heading::before {
         content: '';
         position: absolute;
         inset: 0;
         background: rgba(0, 0, 0, 0.5); /* Dark overlay */
         z-index: 0;
      }

      .heading .content {
         z-index: 1;
         max-width: 700px;
         color: white;
         padding: 0 20px;
      }

      .heading h3 {
         font-family: 'Playfair Display', serif;
         font-size: 3rem;
         color: white;
         margin-bottom: 15px;
         font-weight: 700;
         text-shadow: 0 2px 6px rgba(0,0,0,0.4);
      }

      .heading p {
         font-size: 1.3rem;
         color: #f0f0f0;
         margin-bottom: 15px;
      }

      .heading p a {
         color: #fff;
         font-weight: 500;
         text-decoration: underline;
      }

      .heading p a:hover {
         color: #e6e6ff;
      }

      /* === PRODUCT DETAILS SECTION === */
      .product-details {
         max-width: 1100px;
         margin: 80px auto;
         padding: 0 20px;
      }

      .product-card {
         display: flex;
         flex-wrap: wrap;
         gap: 40px;
         background: #fff;
         border-radius: 18px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.12);
         overflow: hidden;
         transition: transform 0.3s;
      }

      .product-card:hover {
         transform: translateY(-6px);
      }

      .product-image {
         flex: 1;
         min-width: 300px;
         max-width: 500px;
      }

      .product-image img {
         width: 100%;
         height: 400px;
         object-fit: cover;
         border-radius: 18px 0 0 18px;
      }

      .product-info {
         flex: 1;
         min-width: 300px;
         padding: 40px;
         display: flex;
         flex-direction: column;
      }

      .product-info h2 {
         font-family: 'Playfair Display', serif;
         font-size: 2.4rem;
         color: #6a5acd;
         margin-bottom: 15px;
      }

      .product-info .price {
         font-size: 1.5rem;
         color: #6a5acd;
         font-weight: 600;
         margin-bottom: 20px;
      }

      .product-info .details {
         font-size: 1.1rem;
         color: #555;
         line-height: 1.8;
         margin-bottom: 30px;
         flex-grow: 1;
      }

      .product-info form {
         display: flex;
         flex-direction: column;
         gap: 15px;
      }

      .product-info .qty {
         width: 70px;
         padding: 10px;
         border: 1px solid #ddd;
         border-radius: 8px;
         font-size: 1rem;
         text-align: center;
      }

      .btn-option,
      .btn-primary {
         padding: 12px;
         border: none;
         border-radius: 8px;
         font-weight: bold;
         cursor: pointer;
         transition: 0.3s;
         text-align: center;
      }

      .btn-option {
         background: #ff69b4;
         color: #fff;
      }

      .btn-option:hover {
         background: #ff5ca9;
      }

      .btn-primary {
         background: #6a5acd;
         color: #fff;
      }

      .btn-primary:hover {
         background: #5a49b5;
      }

      .more-btn {
         text-align: center;
         margin: 60px 0;
      }

      .more-btn .option-btn {
         display: inline-block;
         padding: 12px 30px;
         background: #6a5acd;
         color: #fff;
         border-radius: 50px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
      }

      .more-btn .option-btn:hover {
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
         .product-card {
            flex-direction: column;
         }

         .product-image img {
            height: 300px;
            border-radius: 18px;
         }

         .heading h3 {
            font-size: 2.5rem;
         }

         .heading p {
            font-size: 1.1rem;
         }
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Hero Banner -->
<section class="heading">
   <div class="content">
      <h3>Product Details</h3>
      <p><a href="home.php">Home</a> / <span>View Product</span></p>
   </div>
</section>

<!-- Product Details -->
<section class="product-details">
   <?php  
   if (isset($_GET['pid'])) {
      $pid = $_GET['pid'];
      $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$pid'") or die('query failed');

      if (mysqli_num_rows($select_products) > 0) {
         while ($fetch_products = mysqli_fetch_assoc($select_products)) {
   ?>
   <div class="product-card">
      <div class="product-image">
         <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="<?php echo $fetch_products['name']; ?>">
      </div>
      <div class="product-info">
         <h2><?php echo $fetch_products['name']; ?></h2>
         <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>
         <div class="details"><?php echo $fetch_products['details']; ?></div>
         <form action="" method="POST">
            <input type="number" name="product_quantity" value="1" min="1" class="qty">
            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
            <input type="submit" value="Add to Wishlist" name="add_to_wishlist" class="btn-option">
            <input type="submit" value="Add to Cart" name="add_to_cart" class="btn-primary">
         </form>
      </div>
   </div>
   <?php
         }
      } else {
         echo '<p class="empty" style="text-align:center; font-size:1.2rem; color:#777; margin:50px 0;">No product details available!</p>';
      }
   }
   ?>

   <div class="more-btn">
      <a href="home.php" class="option-btn">Go to Home Page</a>
   </div>
</section>

<?php @include 'footer.php'; ?>

<!-- Back to Top -->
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