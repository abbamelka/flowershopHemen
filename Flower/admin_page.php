<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>dashboard</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
   /* Dashboard styling only */
   section.dashboard {
      padding: 40px 20px;
      background: #f5f5f5;
      min-height: 100vh;
   }

   section.dashboard .title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #6a5acd;
      text-align: center;
      margin-bottom: 40px;
   }

   section.dashboard .box-container {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: center;
   }

   section.dashboard .box {
      background: #fff;
      border-radius: 15px;
      padding: 30px 20px;
      width: 250px;
      text-align: center;
      box-shadow: none; /* removed black outline */
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
      border: none;
   }

   section.dashboard .box:hover {
      transform: translateY(-8px);
      box-shadow: 0 0 20px 5px #ff69b4; /* pink hover glow */
   }

   section.dashboard .box i {
      font-size: 2.5rem;
      color: #6a5acd;
      margin-bottom: 10px;
      transition: color 0.3s;
   }

   section.dashboard .box:hover i {
      color: #ff69b4; /* icon changes pink on hover */
   }

   section.dashboard .box h3 {
      font-size: 2rem;
      color: #333;
      margin-bottom: 5px;
   }

   section.dashboard .box p {
      font-size: 1rem;
      color: #666;
   }

   @media (max-width: 768px) {
      section.dashboard .box-container {
         flex-direction: column;
         align-items: center;
      }

      section.dashboard .box {
         width: 90%;
         max-width: 300px;
      }
   }
   </style>

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="dashboard">

   <h1 class="title">dashboard</h1>

   <div class="box-container">

      <div class="box">
         <i class="fas fa-hourglass-half"></i>
         <?php
            $total_pendings = 0;
            $select_pendings = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'pending'") or die('query failed');
            while($fetch_pendings = mysqli_fetch_assoc($select_pendings)){
               $total_pendings += $fetch_pendings['total_price'];
            };
         ?>
         <h3>$<?php echo $total_pendings; ?>/-</h3>
         <p>total pendings</p>
      </div>

      <div class="box">
         <i class="fas fa-check-circle"></i>
         <?php
            $total_completes = 0;
            $select_completes = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'completed'") or die('query failed');
            while($fetch_completes = mysqli_fetch_assoc($select_completes)){
               $total_completes += $fetch_completes['total_price'];
            };
         ?>
         <h3>$<?php echo $total_completes; ?>/-</h3>
         <p>completed payments</p>
      </div>

      <div class="box">
         <i class="fas fa-cart-plus"></i>
         <?php
            $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
            $number_of_orders = mysqli_num_rows($select_orders);
         ?>
         <h3><?php echo $number_of_orders; ?></h3>
         <p>orders placed</p>
      </div>

      <div class="box">
         <i class="fas fa-box-open"></i>
         <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            $number_of_products = mysqli_num_rows($select_products);
         ?>
         <h3><?php echo $number_of_products; ?></h3>
         <p>products added</p>
      </div>

      <div class="box">
         <i class="fas fa-users"></i>
         <?php
            $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'user'") or die('query failed');
            $number_of_users = mysqli_num_rows($select_users);
         ?>
         <h3><?php echo $number_of_users; ?></h3>
         <p>normal users</p>
      </div>

      <div class="box">
         <i class="fas fa-user-shield"></i>
         <?php
            $select_admin = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'") or die('query failed');
            $number_of_admin = mysqli_num_rows($select_admin);
         ?>
         <h3><?php echo $number_of_admin; ?></h3>
         <p>admin users</p>
      </div>

      <div class="box">
         <i class="fas fa-address-book"></i>
         <?php
            $select_account = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
            $number_of_account = mysqli_num_rows($select_account);
         ?>
         <h3><?php echo $number_of_account; ?></h3>
         <p>total accounts</p>
      </div>

      <div class="box">
         <i class="fas fa-envelope"></i>
         <?php
            $select_messages = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
            $number_of_messages = mysqli_num_rows($select_messages);
         ?>
         <h3><?php echo $number_of_messages; ?></h3>
         <p>new messages</p>
      </div>

   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>
