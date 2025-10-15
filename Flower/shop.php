<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['add_to_wishlist'])){
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_wishlist_numbers) > 0){
        $message[] = 'already added to wishlist';
    } elseif(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    } else {
        mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
        $message[] = 'product added to wishlist';
    }
}

if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    } else {
        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }
        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'product added to cart';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop | Hemens Flower</title>

   <!-- font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <!-- bootstrap -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <!-- custom css -->
   <link rel="stylesheet" href="css/style.css">

   <style>
   /* Page heading with background image */
   section.heading {
       text-align: center;
       padding: 140px 20px 60px;
       background: url('./flower_shop/melkamu.Jpg') no-repeat center center/cover;
       color: #fff;
       position: relative;
       overflow: hidden;
   }
   /* optional overlay */
   section.heading::before {
       content: '';
       position: absolute;
       inset: 0;
       background: rgba(0,0,0,0.4);
       z-index: 0;
   }
   section.heading h3,
   section.heading p {
       position: relative;
       z-index: 1;
       color: #fff;
   }
   section.heading h3 {
       font-family: 'Playfair Display', serif;
       font-size: 3rem;
       margin-bottom: 15px;
   }
   section.heading p a {
       color: #fff;
       text-decoration: none !important;
   }

   /* Products section */
   section.products {
       background: linear-gradient(135deg, #f3f0fa, #e9e4f5);
       padding: 60px 0;
   }
   .title {
       font-family: 'Playfair Display', serif;
       font-size: 2.2rem;
       text-align: center;
       margin-bottom: 40px;
       color: #6a5acd;
   }

   /* Product card */
   .product-card {
       border-radius: 16px;
       overflow: hidden;
       background: #fff;
       box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
       transition: transform 0.3s, box-shadow 0.3s;
       padding: 20px;
       text-align: center;
   }
   .product-card:hover {
       transform: translateY(-8px);
       box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
   }
   .product-card img {
       max-width: 100%;
       border-radius: 12px;
       margin-bottom: 15px;
   }
   .product-card .name {
       font-weight: 600;
       font-size: 1.1rem;
       margin-bottom: 10px;
       color: #333;
   }
   .product-card .price {
       font-weight: 700;
       color: #6a5acd;
       margin-bottom: 15px;
       font-size: 1.2rem;
   }
   .product-card input[type="number"] {
       width: 70px;
       display: inline-block;
       margin-bottom: 10px;
   }

   /* Buttons same size */
   .btn-wishlist, .btn-cart {
       width: 100%;
       padding: 10px;
       border-radius: 8px;
       font-weight: 600;
       margin-bottom: 5px;
       transition: 0.3s;
   }
   .btn-wishlist {
       background-color: #6a5acd;
       color: #fff;
       border: none;
   }
   .btn-wishlist:hover {
       background-color: #5a4bbf;
   }
   .btn-cart {
       background-color: #ff1493;
       color: #fff;
       border: none;
   }
   .btn-cart:hover {
       background-color:#ff4da6;
   }

   /* Empty message */
   .empty {
       text-align: center;
       font-size: 1.2rem;
       color: #777;
       margin-top: 50px;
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
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Our Shop</h3>
    <p><a href="home.php">home</a> / shop</p>
</section>

<section class="products">
    <h1 class="title">Latest Products</h1>

    <div class="container">
        <div class="row g-4 justify-content-center">
        <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            if(mysqli_num_rows($select_products) > 0){
                while($fetch_products = mysqli_fetch_assoc($select_products)){
        ?>
            <div class="col-12 col-md-6 col-lg-4">
                <form action="" method="POST" class="product-card h-100">
                    <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye float-end"></a>
                    <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
                    <div class="name"><?php echo $fetch_products['name']; ?></div>
                    <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>
                    <input type="number" name="product_quantity" value="1" min="1" class="form-control mb-2">
                    <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
                    <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
                    
                    <!-- Wishlist & Cart buttons -->
                    <input type="submit" value="Add to Wishlist" name="add_to_wishlist" class="btn-wishlist">
                    <input type="submit" value="Add to Cart" name="add_to_cart" class="btn-cart">
                </form>
            </div>
        <?php
                }
            } else {
                echo '<p class="empty">No products added yet!</p>';
            }
        ?>
        </div>
    </div>
</section>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
    <i class="fas fa-arrow-up"></i>
</div>

<?php @include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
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
