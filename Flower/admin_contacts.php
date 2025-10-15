<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit;
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `message` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_contacts.php');
}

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
      /* Remove underline from header menu links */
      header a {
          text-decoration: none !important;
      }
      header a:hover {
          text-decoration: none !important;
      }

      section.messages {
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
          box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
          transition: transform 0.3s, box-shadow 0.3s;
      }
      .box-container .box:hover {
          transform: translateY(-5px);
          box-shadow: 0 16px 42px rgba(106, 90, 205, 0.18), 0 10px 22px rgba(0,0,0,0.10);
      }
      .box-container .box p {
          font-size: 1rem;
          margin-bottom: 8px;
      }
      .box-container .box p span {
          font-weight: 600;
      }
      .box-container .box .delete-btn {
          display: inline-block;
          margin-top: 10px;
          padding: 8px 12px;
          border-radius: 8px;
          text-decoration: none;
          font-weight: 500;
          background: #ff4d6d;
          color: #fff;
          transition: 0.3s;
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

<section class="messages">

   <h1 class="title">messages</h1>

   <div class="box-container">

      <?php
       $select_message = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
       if(mysqli_num_rows($select_message) > 0){
          while($fetch_message = mysqli_fetch_assoc($select_message)){
      ?>
      <div class="box">
         <p>user id : <span><?php echo $fetch_message['user_id']; ?></span> </p>
         <p>name : <span><?php echo $fetch_message['name']; ?></span> </p>
         <p>number : <span><?php echo $fetch_message['number']; ?></span> </p>
         <p>email : <span><?php echo $fetch_message['email']; ?></span> </p>
         <p>message : <span><?php echo $fetch_message['message']; ?></span> </p>
         <a href="admin_contacts.php?delete=<?php echo $fetch_message['id']; ?>" onclick="return confirm('delete this message?');" class="delete-btn">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">you have no messages!</p>';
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
