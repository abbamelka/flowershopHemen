```html
<?php
// index.php - Final Version: Large Text + Image Placeholders
session_start();
// Public landing page – no login redirect
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
   <title>Hemen Flowers | landing</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet" />

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css" />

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
         scroll-behavior: smooth;
      }

      /* Navbar */
      .navbar {
         display: flex;
         justify-content: space-between;
         align-items: center;
         background: #6a5acd;
         padding: 18px 40px;
         position: fixed;
         width: 100%;
         top: 0;
         z-index: 1000;
         box-shadow: 0 3px 12px rgba(0,0,0,0.15);
      }
      .navbar h2 {
         color: #fff;
         margin: 0;
         font-size: 2rem;
         font-family: 'Playfair Display', serif;
      }
      .navbar ul {
         list-style: none;
         display: flex;
         gap: 30px;
      }
      .navbar ul li a {
         color: #fff;
         text-decoration: none;
         font-weight: 500;
         font-size: 1.2rem;
         transition: color 0.3s ease;
      }
      .navbar ul li a:hover {
         color: #e6e6ff;
      }
      .navbar .login-btn {
         background: #fff;
         color: #6a5acd;
         padding: 12px 24px;
         border-radius: 35px;
         font-weight: bold;
         font-size: 1.2rem;
      }
      .navbar .login-btn:hover {
         background: #f0f0ff;
         transform: scale(1.08);
      }

      /* Hamburger Menu */
      .hamburger {
         display: none;
         flex-direction: column;
         cursor: pointer;
         z-index: 1001;
      }
      .hamburger span {
         background: #fff;
         height: 3px;
         width: 25px;
         margin: 3px 0;
         border-radius: 2px;
         transition: all 0.3s ease;
      }
      /* Rotate hamburger into X when active */
      .hamburger.active span:nth-child(1) {
         transform: rotate(45deg) translate(5px, 5px);
      }
      .hamburger.active span:nth-child(2) {
         opacity: 0;
      }
      .hamburger.active span:nth-child(3) {
         transform: rotate(-45deg) translate(7px, -7px);
      }

      /* Responsive Navbar */
      @media (max-width: 768px) {
         .navbar ul {
            display: none;
            flex-direction: column;
            position: absolute;
            top: 70px;
            left: 0;
            width: 100%;
            background: #6a5acd;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
            max-height: calc(100vh - 70px); /* Prevent full-page height */
            overflow-y: auto; /* Allow scrolling if content exceeds */
         }
         .navbar ul.active {
            display: flex;
         }
         .navbar ul li {
            margin: 15px 0;
            text-align: center; /* Center links for better appearance */
         }
         .navbar .login-btn {
            margin: 15px auto;
            display: block;
            text-align: center;
            width: fit-content;
         }
         .hamburger {
            display: flex;
         }
      }

      /* Rest of your existing styles */
      .hero {
         height: 100vh;
         background: linear-gradient(135deg, #f3f0fa, #e9e4f5, #dde9f7);
         color: #333;
         text-align: center;
         padding-top: 90px;
         position: relative;
         overflow: hidden;
      }
      .hero h1 {
         font-family: 'Playfair Display', serif;
         font-size: 3.6rem;
         margin-bottom: 20px;
         color: #5d4c9d;
         max-width: 900px;
         margin-left: auto;
         margin-right: auto;
      }
      .hero p {
         font-size: 1.6rem;
         margin-bottom: 40px;
         color: #333;
         max-width: 850px;
         margin-left: auto;
         margin-right: auto;
      }
      .hero .btn {
         display: inline-block;
         margin: 12px 18px;
         padding: 16px 32px;
         background: #6a5acd;
         color: #fff;
         border-radius: 55px;
         text-decoration: none;
         font-weight: bold;
         font-size: 1.3rem;
         transition: all 0.4s ease;
      }
      .hero .btn:hover {
         background: #5a49b5;
         transform: translateY(-4px);
      }
      .hero .btn.secondary {
         background: transparent;
         border: 2px solid #6a5acd;
         color: #6a5acd;
      }
      .hero .btn.secondary:hover {
         background: rgba(106, 90, 205, 0.1);
      }
      .scroll-down {
         position: absolute;
         bottom: 50px;
         left: 50%;
         transform: translateX(-50%);
         color: #6a5acd;
         font-size: 2.4rem;
         animation: bounce 2s infinite;
         cursor: pointer;
         z-index: 10;
      }
      @keyframes bounce {
         0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
         }
         40% {
            transform: translateY(-25px) translateX(-50%);
         }
         60% {
            transform: translateY(-12px) translateX(-50%);
         }
      }
      .slider-container {
         width: 90%;
         max-width: 1050px;
         margin: 60px auto 0;
         overflow: hidden;
         border-radius: 14px;
         box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      }
      .slider {
         display: flex;
         transition: transform 0.8s ease;
         width: 100%;
      }
      .slider img {
         width: 100%;
         height: 450px;
         object-fit: cover;
         flex-shrink: 0;
         border-radius: 12px;
      }
      section {
         padding: 110px 20px;
         max-width: 1300px;
         margin: 0 auto;
      }
      .section-heading {
         text-align: center;
         margin-bottom: 70px;
      }
      .section-heading h2 {
         font-family: 'Playfair Display', serif;
         font-size: 3.2rem;
         color: #6a5acd;
      }
      .section-heading p {
         font-size: 1.4rem;
         color: #555;
         margin-top: 20px;
      }
      .three-column-grid,
      .testimonials-grid {
         display: flex;
         flex-wrap: wrap;
         gap: 40px;
         justify-content: center;
         margin-top: 30px;
      }
      .three-column-grid > div,
      .testimonials-grid > div {
         flex: 1;
         min-width: 300px;
         padding: 35px 30px;
         background: #fff;
         border-radius: 16px;
         box-shadow: 0 8px 25px rgba(106, 90, 205, 0.14);
         text-align: center;
         transition: transform 0.3s ease;
      }
      .three-column-grid > div:hover,
      .testimonials-grid > div:hover {
         transform: translateY(-12px);
      }
      .col-img {
         width: 80px;
         height: 80px;
         border-radius: 50%;
         object-fit: cover;
         border: 4px solid #6a5acd;
         margin: 0 auto 18px;
         display: block;
         background: #eee;
         color: #aaa;
         line-height: 80px;
         font-size: 1.2rem;
      }
      .three-column-grid h3,
      .testimonials-grid h3 {
         font-size: 1.7rem;
         color: #6a5acd;
         margin-bottom: 20px;
         font-weight: 600;
      }
      .three-column-grid p,
      .testimonials-grid p {
         font-size: 1.25rem;
         color: #333;
         line-height: 1.8;
         margin-bottom: 0;
      }
      .testimonial {
         position: relative;
      }
      .testimonial img,
      .testimonial .placeholder {
         width: 90px;
         height: 90px;
         border-radius: 50%;
         object-fit: cover;
         border: 4px solid #6a5acd;
         margin: 0 auto 20px;
         display: block;
      }
      .testimonial .placeholder {
         background: #eee;
         color: #aaa;
         font-size: 1.4rem;
         line-height: 90px;
         text-align: center;
      }
      .testimonials-grid .name {
         font-weight: bold;
         color: #6a5acd;
         margin-top: 10px;
         font-size: 1.35rem;
         display: block;
      }
      .contact-info {
         text-align: center;
         font-size: 1.35rem;
         color: #333;
         line-height: 2.4;
         max-width: 700px;
         margin: 35px auto 0;
         font-weight: 500;
      }
      .contact-info a {
         color: #6a5acd;
         text-decoration: none;
      }
      .contact-info i {
         color: #6a5acd;
         width: 40px;
         font-size: 1.3rem;
      }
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

<!-- Navbar -->
<div class="navbar">
   <h2>Hemen Flowers</h2>
   <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#why-choose-us">Why Us</a></li>
      <li><a href="#testimonials">Reviews</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="login.php" class="login-btn">Login</a></li>
   </ul>
   <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
   </div>
</div>

<!-- Hero Section -->
<section id="home" class="hero">
   <h1>Welcome to Hemen Flowers – Where Beauty Meets Nature’s Art</h1>
   <p>Delivering fresh, handcrafted floral arrangements with quality, care, and love.</p>
   <div>
      <a href="shop.php" class="btn">Shop Now</a>
      <a href="#about" class="btn secondary">Learn More</a>
      <a href="#about" class="btn">About Us</a>
   </div>

   <!-- Image Slider -->
   <div class="slider-container">
      <div class="slider" id="imageSlider">
         <img src="flowers/beach florist.jpg" alt="Beach Florist">
         <img src="flowers/bloomnation.jpg" alt="Bloomnation">
         <img src="flowers/cottage rose.jpg" alt="Cottage Rose">
         <img src="flowers/fun bloomnation.jpg" alt="Fun Bloomnation">
         <img src="flowers/lavendor rose.jpg" alt="Lavender Rose">
         <img src="flowers/pink bouquet.jpg" alt="Pink Bouquet">
         <img src="flowers/pink queen rose.jpg" alt="Pink Queen Rose">
      </div>
   </div>

   <!-- Scroll Down Arrow -->
   <div class="scroll-down" onclick="document.getElementById('about').scrollIntoView({ behavior: 'smooth' })">
      <i class="fas fa-chevron-down"></i>
   </div>
</section>

<!-- About Section - 3 Columns with Image Placeholders -->
<section id="about">
   <div class="section-heading">
      <h2>About Hemen Flowers</h2>
      <p>We bring joy through the language of flowers</p>
   </div>

   <div class="three-column-grid">
      <div>
         <img src="images/team-1.jpg" alt="Team" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='?';">
         <h3>Our Mission</h3>
         <p>To spread joy and beauty through handcrafted floral arrangements made with love and sustainability.</p>
      </div>
      <div>
         <img src="images/team-2.jpg" alt="Team" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='?';">
         <h3>Our Craft</h3>
         <p>Each bouquet is designed by expert florists using the freshest seasonal blooms.</p>
      </div>
      <div>
         <img src="images/team-3.jpg" alt="Team" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='?';">
         <h3>Our Promise</h3>
         <p>Fresh flowers, on-time delivery, and a smile with every order.</p>
      </div>
   </div>

   <div style="text-align: center; margin-top: 70px;">
      <a href="about.php" class="btn">Learn More About Us</a>
   </div>
</section>

<!-- Services Section - 3 Columns with Icons or Images -->
<section id="services">
   <div class="section-heading">
      <h2>Our Services</h2>
      <p>From simple sprays to grand arrangements</p>
   </div>

   <div class="three-column-grid">
      <div>
         <img src="images/service-floral.jpg" alt="Floral" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='🌸';">
         <h3>Floral Arrangements</h3>
         <p>Elegant bouquets crafted with seasonal blooms for birthdays, anniversaries, and special moments.</p>
      </div>
      <div>
         <img src="images/service-wedding.jpg" alt="Wedding" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='💍';">
         <h3>Wedding Florals</h3>
         <p>Full-service wedding floral design, from bridal bouquets to ceremony arches and centerpieces.</p>
      </div>
      <div>
         <img src="images/service-delivery.jpg" alt="Delivery" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='🚚';">
         <h3>Same-Day Delivery</h3>
         <p>Fresh flowers delivered to your doorstep or loved one’s door — same day, every day.</p>
      </div>
   </div>

   <div style="text-align: center; margin-top: 70px;">
      <a href="shop.php" class="btn">Explore Our Services</a>
   </div>
</section>

<!-- Why Choose Us - 3 Columns -->
<section id="why-choose-us">
   <div class="section-heading">
      <h2>Why Choose Hemen Flowers?</h2>
      <p>Because every flower tells a story</p>
   </div>

   <div class="three-column-grid">
      <div>
         <img src="images/icon-reliable.jpg" alt="Reliable" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='✓';">
         <h3>Reliable Service</h3>
         <p>We deliver fresh, vibrant flowers on time, every time — no exceptions.</p>
      </div>
      <div>
         <img src="images/icon-expert.jpg" alt="Expert" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👨‍🌾';">
         <h3>Expert Florists</h3>
         <p>Our team has years of experience in floral artistry and customer care.</p>
      </div>
      <div>
         <img src="images/icon-customer.jpg" alt="Customer" class="col-img" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='❤️';">
         <h3>Customer Focused</h3>
         <p>Your satisfaction is our mission — we go the extra mile for you.</p>
      </div>
   </div>

   <!-- 4th Feature -->
   <div style="text-align: center; margin-top: 50px;">
      <div style="display: inline-block; padding: 30px; background: #fff; border-radius: 16px; box-shadow: 0 8px 25px rgba(106, 90, 205, 0.14); max-width: 500px;">
         <img src=" flowers/icon-innovative.jpg" alt="Innovative" class="col-img" style="margin-bottom: 20px;" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='✨';">
         <h3 style='color: #6a5acd; margin-bottom: 14px; font-size: 1.7rem;'>Innovative Designs</h3>
         <p style='font-size: 1.25rem; color: #333; line-height: 1.8;'>We blend tradition with modern trends for unique, eye-catching arrangements.</p>
      </div>
   </div>
</section>

<!-- Testimonials - 3 Columns with Client Images -->
<section id="testimonials">
   <div class="section-heading">
      <h2>What Our Clients Say</h2>
      <p>Real feedback from happy customers</p>
   </div>

   <div class="testimonials-grid">
      <div class="testimonial">
         <img src="clients/james.jpg" alt="James" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👨';">
         <p>"The bouquet was absolutely stunning — my wife cried happy tears. Thank you!"</p>
         <div class="name">— James L.</div>
      </div>
      <div class="testimonial">
         <img src="clients/sarah.jpg" alt="Sarah" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👩';">
         <p>"Fast delivery, fresh flowers, and excellent packaging. Will order again!"</p>
         <div class="name">— Sarah M.</div>
      </div>
      <div class="testimonial">
         <img src="clients/lisa.jpg" alt="Lisa" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👩‍💼';">
         <p>"They made my wedding florals magical. Every detail was perfect."</p>
         <div class="name">— Lisa K.</div>
      </div>
      <div class="testimonial">
         <img src="clients/mark.jpg" alt="Mark" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👨';">
         <p>"Beautiful packaging and fast shipping. My mom loved it!"</p>
         <div class="name">— Mark T.</div>
      </div>
      <div class="testimonial">
         <img src="clients/anna.jpg" alt="Anna" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👩';">
         <p>"Perfect for last-minute gifts. I’ll be back!"</p>
         <div class="name">— Anna P.</div>
      </div>
      <div class="testimonial">
         <img src="clients/david.jpg" alt="David" class="placeholder" onerror="this.src=''; this.classList.add('placeholder'); this.textContent='👨';">
         <p>"The flowers lasted over a week! So fresh and vibrant."</p>
         <div class="name">— David R.</div>
      </div>
   </div>
</section>

<!-- Contact Section -->
<section id="contact">
   <div class="section-heading">
      <h2>Get in Touch</h2>
      <p>Have questions or want to work with us? Reach out today!</p>
   </div>
   <div class="contact-info">
      <p><i class="fas fa-envelope"></i> <a href="mailto:hemeng@gmail.com">hemeng@gmail.com</a></p>
      <p><i class="fas fa-phone"></i> <a href="tel:+251988112739">+251-988112739</a></p>
      <p><i class="fas fa-map-marker-alt"></i> 22 (haya-hulet), Addis Ababa</p>
   </div>
   <div style="text-align: center; margin-top: 40px;">
      <a href="contact.php" class="btn">Send Us a Message</a>
   </div>
</section>

<!-- Use Your Original Footer -->
<?php @include 'footer.php'; ?>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop" onclick="topFunction()">
	&nbsp;
   <i class="fas fa-arrow-up"></i>
</div>

<!-- JavaScript -->
<script>
   // Navbar Toggle
   const hamburger = document.querySelector('.hamburger');
   const navLinks = document.querySelector('.navbar ul');
   const navItems = document.querySelectorAll('.navbar ul li a');

   // Toggle menu on hamburger click
   hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      navLinks.classList.toggle('active');
   });

   // Close menu when a nav item is clicked
   navItems.forEach(item => {
      item.addEventListener('click', () => {
         hamburger.classList.remove('active');
         navLinks.classList.remove('active');
      });
   });

   // Image Slider
   const slider = document.getElementById('imageSlider');
   const totalImages = slider.children.length;
   let currentIndex = 0;

   function nextSlide() {
      currentIndex = (currentIndex + 1) % totalImages;
      slider.style.transform = `translateX(-${currentIndex * 100}%)`;
   }
   setInterval(nextSlide, 3000);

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
```