<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['add_product'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = mysqli_real_escape_string($conn, $_POST['price']);
   $details = mysqli_real_escape_string($conn, $_POST['details']);
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folter = 'uploaded_img/'.$image;

   $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed');

   if(mysqli_num_rows($select_product_name) > 0){
      $message[] = 'product name already exist!';
   }else{
      $insert_product = mysqli_query($conn, "INSERT INTO `products`(name, details, price, image) VALUES('$name', '$details', '$price', '$image')") or die('query failed');

      if($insert_product){
         if($image_size > 2000000){
            $message[] = 'image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folter);
            $message[] = 'product added successfully!';
         }
      }
   }

}

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $select_delete_image = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die('query failed');
   $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
   unlink('uploaded_img/'.$fetch_delete_image['image']);
   mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `wishlist` WHERE pid = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die('query failed');
   header('location:admin_products.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>products</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      /* Remove underline from header menu links */
      header a {
          text-decoration: none !important;
      }
      header a:hover {
          text-decoration: none !important;
      }

      /* Add product section */
      section.add-products {
          background: linear-gradient(135deg, #f3f0fa, #e9e4f5);
          padding: 60px 20px;
          text-align: center;
      }
      section.add-products form {
          max-width: 600px;
          margin: 0 auto;
          background: #fff;
          padding: 30px;
          border-radius: 16px;
          box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
      }
      section.add-products form h3 {
          font-family: 'Playfair Display', serif;
          color: #6a5acd;
          margin-bottom: 20px;
          font-size: 2rem;
      }
      section.add-products form .box {
          width: 100%;
          padding: 10px 15px;
          margin: 10px 0;
          border-radius: 8px;
          border: 1px solid #6a5acd;
          font-size: 1rem;
      }
      section.add-products form .btn {
          width: 100%;
          padding: 12px;
          background: #6a5acd;
          color: #fff;
          font-weight: bold;
          border: none;
          border-radius: 8px;
          cursor: pointer;
          transition: 0.3s;
      }
      section.add-products form .btn:hover {
          background: #5a49b5;
      }

      /* Show products section */
      section.show-products {
          padding: 60px 20px;
          background: linear-gradient(135deg, #f3f0fa, #e9e4f5);
      }
      .box-container {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
          gap: 25px;
          max-width: 1200px;
          margin: 0 auto;
      }
      .box-container .box {
          background: #fff;
          border-radius: 16px;
          padding: 20px;
          text-align: center;
          transition: transform 0.3s, box-shadow 0.3s;
          box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
      }
      .box-container .box:hover {
          transform: translateY(-5px);
          box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
      }
      .box-container .box .price {
          font-size: 1.5rem;
          font-weight: 700;
          color: #6a5acd;
          margin-bottom: 10px;
      }
      .box-container .box .image {
          width: 100%;
          height: 200px;
          object-fit: cover;
          border-radius: 12px;
          margin-bottom: 10px;
      }
      .box-container .box .name {
          font-size: 1.2rem;
          font-weight: 600;
          margin-bottom: 8px;
      }
      .box-container .box .details {
          font-size: 1rem;
          color: #555;
          margin-bottom: 15px;
      }
      .box-container .box .option-btn,
      .box-container .box .delete-btn {
          display: inline-block;
          margin: 5px;
          padding: 8px 12px;
          border-radius: 8px;
          text-decoration: none;
          font-weight: 500;
          transition: 0.3s;
      }
      .box-container .box .option-btn {
          background: #6a5acd;
          color: #fff;
      }
      .box-container .box .option-btn:hover {
          background: #5a49b5;
      }
      .box-container .box .delete-btn {
          background: #ff4d6d;
          color: #fff;
      }
      .box-container .box .delete-btn:hover {
          background: #e43f5b;
      }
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

      @media (max-width: 768px) {
          .box-container {
              grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
          }
      }
   </style>
</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="add-products">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>add new product</h3>
      <input type="text" class="box" required placeholder="enter product name" name="name">
      <input type="number" min="0" class="box" required placeholder="enter product price" name="price">
      <textarea name="details" class="box" required placeholder="enter product details" cols="30" rows="10"></textarea>
      <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
      <input type="submit" value="add product" name="add_product" class="btn">
   </form>

</section>

<section class="show-products">

   <div class="box-container">

      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <div class="box">
         <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>
         <img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="details"><?php echo $fetch_products['details']; ?></div>
         <a href="admin_update_product.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">update</a>
         <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>
   </div>
</section>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
    <i class="fas fa-arrow-up"></i>
</div>

<script src="js/admin_script.js"></script>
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
