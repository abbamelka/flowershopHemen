<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

    if (mysqli_num_rows($select_message) > 0) {
        $message[] = 'Message sent already!';
    } else {
        mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
        $message[] = 'Message sent successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us | Hemen Flowers</title>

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

      /* === CONTACT SECTION === */
      .contact-container {
         max-width: 800px;
         margin: 80px auto 100px;
         padding: 0 20px;
      }
      .contact-form {
         background: #fff;
         border-radius: 18px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.12);
         padding: 50px;
         text-align: center;
      }
      .contact-form h3 {
         font-family: 'Playfair Display', serif;
         font-size: 2.4rem;
         color: #6a5acd;
         margin-bottom: 40px;
      }

      .form-group {
         margin-bottom: 20px;
      }
      .form-group input,
      .form-group textarea {
         width: 100%;
         padding: 14px 18px;
         font-size: 1rem;
         color: #333;
         border: 1px solid #ddd;
         border-radius: 8px;
         outline: none;
         transition: 0.3s;
         box-shadow: 0 0 0 1px rgba(106, 90, 205, 0.1) inset;
      }
      .form-group input:focus,
      .form-group textarea:focus {
         border-color: #6a5acd;
         box-shadow: 0 0 0 1px #6a5acd inset, 0 0 0 4px rgba(106, 90, 205, 0.1);
      }
      .form-group textarea {
         min-height: 150px;
         resize: vertical;
         font-family: 'Lato', sans-serif;
      }

      .submit-btn {
         display: block;
         width: 100%;
         padding: 14px;
         background: #6a5acd;
         color: #fff;
         border: none;
         border-radius: 8px;
         font-size: 1.2rem;
         font-weight: bold;
         cursor: pointer;
         transition: 0.3s;
         margin-top: 10px;
      }
      .submit-btn:hover {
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
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Hero Banner -->
<section class="hero-banner">
   <div class="content">
      <h1>Contact Us</h1>
      <p><a href="home.php">Home</a> / Contact</p>
   </div>
</section>

<!-- Contact Form -->
<section class="contact-container">
   <div class="contact-form">
      <h3>Send Us a Message</h3>
      <form action="" method="POST">
         <div class="form-group">
            <input type="text" name="name" placeholder="Your Name" required>
         </div>
         <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" required>
         </div>
         <div class="form-group">
            <input type="number" name="number" placeholder="Your Phone Number" required>
         </div>
         <div class="form-group">
            <textarea name="message" placeholder="Your Message" required></textarea>
         </div>
         <button type="submit" name="send" class="submit-btn">Send Message</button>
      </form>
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