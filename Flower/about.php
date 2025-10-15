<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About Us</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

      /* Page Title Section with Flower Background */
      section.heading {
         text-align: center;
         padding: 140px 20px 60px;
         background: url('./flower_shop/melkamu.Jpg') no-repeat center center/cover;
         color: #fff;
         position: relative;
         overflow: hidden;
      }
      section.heading::before {
         content: '';
         position: absolute;
         inset: 0;
         background: rgba(0,0,0,0.4); /* overlay for readability */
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
      section.heading p a:hover {
         text-decoration: underline;
      }

      /* About Section */
      .about {
         max-width: 1300px;
         margin: 100px auto;
         padding: 0 20px;
      }
      .about .flex {
         display: flex;
         flex-wrap: wrap;
         align-items: center;
         gap: 50px;
         margin-bottom: 80px;
         background: #fff;
         border-radius: 16px;
         overflow: hidden;
         box-shadow: 0 8px 25px rgba(106, 90, 205, 0.12);
      }
      .about .image {
         flex: 1;
         min-width: 280px;
         padding: 20px;
      }
      .about .image img {
         width: 100%;
         height: auto;
         border-radius: 12px;
         box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      }
      .about .content {
         flex: 1;
         min-width: 280px;
         padding: 40px;
         text-align: center;
      }
      .about .content h3 {
         font-size: 1.8rem;
         color: #6a5acd;
         margin-bottom: 20px;
      }
      .about .content p {
         font-size: 1.25rem;
         color: #333;
         line-height: 1.8;
         margin-bottom: 25px;
      }
      .about .content .btn {
         display: inline-block;
         padding: 12px 28px;
         background: #6a5acd; /* flower shop purple */
         color: #fff;
         text-decoration: none;
         border-radius: 8px;
         font-weight: bold;
         font-size: 1.15rem;
         transition: 0.3s;
      }
      .about .content .btn:hover {
         background: #5a49b5;
         transform: translateY(-3px);
      }

      /* Reviews Section */
      .reviews {
         max-width: 1300px;
         margin: 0 auto 120px;
         padding: 0 20px;
         text-align: center;
      }
      .reviews .title {
         font-family: 'Playfair Display', serif;
         font-size: 3rem;
         color: #6a5acd;
         margin-bottom: 20px;
      }

      .box-container {
         display: flex;
         flex-wrap: wrap;
         justify-content: center;
         gap: 40px;
      }

      /* Review Card */
      .reviews .box {
         position: relative;
         flex: 1;
         min-width: 300px;
         max-width: 350px;
         padding: 35px;
         background: #fff;
         border-radius: 18px;
         box-shadow:
            0 10px 30px rgba(106, 90, 205, 0.10),
            0 6px 14px rgba(0, 0, 0, 0.06);
         text-align: center;
         transition: all 0.4s ease;
      }
      .reviews .box img,
      .reviews .box .placeholder {
         width: 96px;
         height: 96px;
         border-radius: 50%;
         border: none !important;
         padding: 4px;
         background:
            radial-gradient(circle at 30% 30%, rgba(255,192,203,0.55), rgba(255,192,203,0) 60%),
            conic-gradient(from 180deg, #e7c7ff, #cbb6ff, #ffb6d5, #e7c7ff);
         box-shadow: 0 8px 18px rgba(106, 90, 205, 0.18);
         object-fit: cover;
         margin: 0 auto 20px;
         display: block;
      }
      .reviews .box .placeholder {
         display: flex;
         align-items: center;
         justify-content: center;
         font-weight: 700;
         font-size: 1.1rem;
         color: #6a5acd;
      }
      .reviews .box .stars {
         display: inline-flex;
         align-items: center;
         gap: 6px;
         padding: 8px 12px;
         margin-bottom: 14px;
         border-radius: 12px;
         background: #faf9ff;
         box-shadow: inset 0 0 0 1px rgba(106,90,205,.10);
         color: #ffcc00;
      }
      .reviews .box .stars i:hover {
         transform: scale(1.15);
      }
      .reviews .box p {
         color: #2f2a44;
         font-size: 1.05rem;
         margin-bottom: 14px;
         font-style: italic;
      }
      .reviews .box h3 {
         font-weight: 600;
         letter-spacing: .2px;
         color: #6a5acd;
         margin: 0;
      }
      .reviews .box:hover {
         transform: translateY(-8px);
         box-shadow:
            0 16px 42px rgba(106, 90, 205, 0.18),
            0 10px 22px rgba(0, 0, 0, 0.10);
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
         transform: scale(1.15);
      }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<!-- Page Title -->
<section class="heading">
   <h3>about us</h3>
   <p><a href="home.php">home</a> / about</p>
</section>

<!-- About Content -->
<section class="about">
   <div class="flex">
      <div class="image">
         <img src="images/about-img-1.png" alt="">
      </div>
      <div class="content">
         <h3>why choose us?</h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum odit voluptatum alias sed est in magni nihil nisi deleniti nostrum.</p>
         <a href="shop.php" class="btn">shop now</a>
      </div>
   </div>

   <div class="flex">
      <div class="content">
         <h3>what we provide?</h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum odit voluptatum alias sed est in magni nihil nisi deleniti nostrum.</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>
      <div class="image">
         <img src="images/about-img-2.jpg" alt="">
      </div>
   </div>

   <div class="flex">
      <div class="image">
         <img src="images/about-img-3.jpg" alt="">
      </div>
      <div class="content">
         <h3>who we are?</h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum odit voluptatum alias sed est in magni nihil nisi deleniti nostrum.</p>
         <a href="#reviews" class="btn">clients reviews</a>
      </div>
   </div>
</section>

<!-- Reviews Section -->
<section class="reviews" id="reviews">
   <h1 class="title">client's reviews</h1>

   <div class="box-container">
      <?php
      $reviews = [
         ['pic-1.png', 'John Deo'],
         ['pic-2.png', 'John Deo'],
         ['pic-3.png', 'John Deo'],
         ['pic-4.png', 'John Deo'],
         ['pic-5.png', 'John Deo'],
         ['pic-6.png', 'John Deo']
      ];
      foreach ($reviews as $review):
      ?>
      <div class="box">
         <img src="images/<?= $review[0] ?>" alt="Client" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👤';">
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia animi consequatur nostrum cumque itaque ducimus, iure expedita voluptates. Minima, minus.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><?= $review[1] ?></h3>
      </div>
      <?php endforeach; ?>
   </div>
</section>

<?php @include 'footer.php'; ?>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
   <i class="fas fa-arrow-up
