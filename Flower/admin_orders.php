<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['update_order'])){
   $order_id = $_POST['order_id'];
   $update_payment = $_POST['update_payment'];
   mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'") or die('query failed');
   $message[] = 'Payment status has been updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_orders.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>admin orders</title>

   <!-- font awesome cdn -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      /* Remove underline from header links */
      header a {
         text-decoration: none !important;
      }
      header a:hover {
         text-decoration: none !important;
      }

      section.placed-orders {
         padding: 60px 20px;
         background: linear-gradient(135deg, #f3f0fa, #e9e4f5);
      }

      .title {
         font-family: 'Playfair Display', serif;
         font-size: 2.5rem;
         text-align: center;
         margin-bottom: 40px;
         color: #6a5acd;
      }

      .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
         gap: 25px;
         max-width: 1200px;
         margin: 0 auto;
      }

      .box-container .box {
         background: #fff;
         border-radius: 16px;
         padding: 25px;
         box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
         transition: transform 0.3s, box-shadow 0.3s;
      }

      .box-container .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
      }

      .box p {
         margin: 8px 0;
         font-size: 1rem;
         color: #555;
      }

      .box span {
         font-weight: 600;
         color: #333;
      }

      select {
         padding: 8px 12px;
         border-radius: 8px;
         border: 1px solid #6a5acd;
         margin-right: 10px;
      }

      .option-btn, .delete-btn {
         padding: 8px 12px;
         border-radius: 8px;
         text-decoration: none;
         font-weight: 500;
         transition: 0.3s;
         cursor: pointer;
         border: none;
      }

      .option-btn {
         background: #6a5acd;
         color: #fff;
      }

      .option-btn:hover {
         background: #5a49b5;
      }

      .delete-btn {
         background: #ff4d6d;
         color: #fff;
      }

      .delete-btn:hover {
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         }
      }
   </style>
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="placed-orders">

   <h1 class="title">Placed Orders</h1>

   <div class="box-container">

      <?php
         $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
         if(mysqli_num_rows($select_orders) > 0){
            while($fetch_orders = mysqli_fetch_assoc($select_orders)){
      ?>
      <div class="box">
         <p>User ID : <span><?php echo $fetch_orders['user_id']; ?></span></p>
         <p>Placed On : <span><?php echo $fetch_orders['placed_on']; ?></span></p>
         <p>Name : <span><?php echo $fetch_orders['name']; ?></span></p>
         <p>Number : <span><?php echo $fetch_orders['number']; ?></span></p>
         <p>Email : <span><?php echo $fetch_orders['email']; ?></span></p>
         <p>Address : <span><?php echo $fetch_orders['address']; ?></span></p>
         <p>Total Products : <span><?php echo $fetch_orders['total_products']; ?></span></p>
         <p>Total Price : <span>$<?php echo $fetch_orders['total_price']; ?>/-</span></p>
         <p>Payment Method : <span><?php echo $fetch_orders['method']; ?></span></p>
         <form action="" method="post">
            <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
            <select name="update_payment">
               <option disabled selected><?php echo $fetch_orders['payment_status']; ?></option>
               <option value="pending">pending</option>
               <option value="completed">completed</option>
            </select>
            <input type="submit" name="update_order" value="update" class="option-btn">
            <a href="admin_orders.php?delete=<?php echo $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('delete this order?');">delete</a>
         </form>
      </div>
      <?php
            }
         }else{
            echo '<p class="empty">No orders placed yet!</p>';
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
