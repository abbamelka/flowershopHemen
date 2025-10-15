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
   <title>Home | Hemen flowers</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <!-- Bootstrap -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Remove underline from header & footer menu links */
      header a, footer a { text-decoration: none !important; }
      header a:hover, footer a:hover { text-decoration: none !important; }

      /* Reset & Base */
      * { margin: 0; padding: 0; box-sizing: border-box; }
      body {
         font-family: 'Lato', sans-serif;
         color: #222;
         background: #f8f7fc;
         line-height: 1.8;
      }

      /* Footer links */
      footer a { text-decoration: none !important; color: inherit; }
      footer a:hover { text-decoration: none !important; }

      /* Home Banner */
      .home {
         height: 80vh;
         background-image: url('./flower_shop/melkamu.Jpg');
         background-size: cover;
         background-position: center;
         background-repeat: no-repeat;
         display: flex;
         align-items: center;
         justify-content: center;
         text-align: center;
         padding: 0 20px;
         position: relative;
         overflow: hidden;
      }

      /* Optional overlay (can remove if not needed) */
      .home::before {
         content: '';
         position: absolute;
         inset: 0;
         background: rgba(0, 0, 0, 0.4); /* dark overlay */
         z-index: 0;
      }

      .home .content {
         max-width: 700px;
         z-index: 1;
         color: white !important;
      }

      .home .content h3,
      .home .content p,
      .home .content a.btn.hero-btn {
         color: white !important;
      }

      .btn.hero-btn {
         display: inline-block;
         padding: 14px 30px;
         background: #6a5acd;
         color: #fff;
         text-decoration: none;
         border-radius: 50px;
         font-weight: bold;
         font-size: 1.2rem;
         transition: 0.3s;
      }
      .btn.hero-btn:hover { background: #5a49b5; transform: translateY(-3px); }

      /* Latest Products Section */
      section.products {
         background: linear-gradient(135deg, #f3f0fa, #e9e4f5);
         padding: 80px 0;
      }
      .products .section-title {
         font-family: 'Playfair Display', serif;
         color: #6a5acd;
         font-size: 2.8rem;
      }

      /* Product Card */
      .product-card.card {
         border: 0 !important;
         border-radius: 16px;
         overflow: hidden;
         transition: transform 0.3s, box-shadow 0.3s;
         box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
         background: #fff;
         position: relative;
      }
      .product-card.card:hover {
         transform: translateY(-8px);
         box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
      }
      .product-card .card-img-top {
         height: 200px;
         object-fit: cover;
         border-radius: 12px;
         margin: 12px;
      }

      .view-icon {
         position: absolute;
         top: 10px;
         right: 10px;
         font-size: 1.3rem;
         color: #6a5acd;
      }

      .card-price { color: #6a5acd; font-weight: 500; }

      .btn-primary {
         background: #6a5acd;
         color: #fff;
         border-radius: 8px;
         font-weight: bold;
         transition: 0.3s;
         border: none;
      }
      .btn-primary:hover { background: #5a49b5; }

      .btn-wishlist {
         background: #ff69b4;
         color: #fff;
         border-radius: 8px;
         font-weight: bold;
         border: none;
      }
      .btn-wishlist:hover { background: #ff69b4; }

      .qty-input {
         width: 70px;
         text-align: center;
         border-radius: 8px;
         border: 1px solid #6a5acd;
         font-weight: 600;
         color: #333;
         padding: 5px 8px;
      }

      /* Contact CTA */
      .home-contact {
         min-height: 60vh;
         background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                     url('images/contact-bg.jpg') no-repeat center center/cover;
         display: flex;
         align-items: center;
         justify-content: center;
         text-align: center;
         color: #fff;
         padding: 60px 20px;
      }
      .home-contact .content h3 { font-size: 3rem; margin-bottom: 20px; }
      .home-contact .content p { font-size: 1.3rem; margin-bottom: 30px; }
      .home-contact .btn { background: #6a5acd; color: #fff; border-radius: 50px; padding: 12px 28px; }
      .home-contact .btn:hover { background: #5a49b5; }

      /* Back to Top */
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
      .back-to-top.show { opacity: 1; visibility: visible; }
      .back-to-top:hover { background: #5a49b5; transform: scale(1.05); }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Home Banner -->
<section class="home">
   <div class="content">
      <h3>New Collections</h3>
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maxime reiciendis, modi placeat sit cumque molestiae.</p>
      <a href="shop.php" class="btn hero-btn">Discover More</a>
   </div>
</section>

<!-- Latest Products -->
<section class="products">
   <div class="container">
      <h1 class="text-center mb-5 section-title">Latest Products</h1>
      <div class="row g-4 justify-content-center">
         <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 6") or die('query failed');
         if (mysqli_num_rows($select_products) > 0) {
            while ($fetch_products = mysqli_fetch_assoc($select_products)) {
         ?>
         <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 product-card">
               <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="view-icon">
                  <i class="fas fa-eye"></i>
               </a>
               <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($fetch_products['name']); ?>">
               <div class="card-body d-flex flex-column">
                  <h5 class="card-title"><?php echo $fetch_products['name']; ?></h5>
                  <div class="card-price mb-3">$<?php echo $fetch_products['price']; ?>/-</div>

                  <form action="" method="POST" class="mt-auto">
                     <div class="mb-3 d-flex justify-content-center">
                        <input type="number" name="product_quantity" value="1" min="1" class="form-control qty-input">
                     </div>

                     <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                     <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
                     <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
                     <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">

                     <button type="submit" name="add_to_wishlist" class="btn btn-wishlist w-100 mb-2">Add to Wishlist</button>
                     <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                  </form>
               </div>
            </div>
         </div>
         <?php
            }
         } else {
            echo '<p class="empty text-center" style="font-size:1.1rem; color:#777;">No products added yet!</p>';
         }
         ?>
      </div>

      <div class="text-center mt-5">
         <a href="shop.php" class="btn btn-wishlist px-4 py-2" style="border-radius:50px;">Load More</a>
      </div>
   </div>
</section>

<!-- Contact CTA -->
<section class="home-contact">
   <div class="content">
      <h3>Have Any Questions?</h3>
      <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Distinctio officia aliquam quis saepe? Quia, libero.</p>
      <a href="contact.php" class="btn">Contact Us</a>
   </div>
</section>

<?php @include 'footer.php'; ?>

<!-- Back to Top -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
   <i class="fas fa-arrow-up"></i>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
