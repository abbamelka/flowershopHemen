<?php
@include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);
   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, md5($filter_pass));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $row = mysqli_fetch_assoc($select_users);
      if($row['user_type'] == 'admin'){
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
      } elseif($row['user_type'] == 'user'){
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
      } else {
         $message[] = 'no user found!';
      }
   } else {
      $message[] = 'incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
   <style>
      body {
         margin: 0;
         padding: 0;
         font-family: 'Lato', sans-serif;
         background: linear-gradient(135deg, #fdf8ff, #f9f6ff);
         display: flex;
         justify-content: center;
         align-items: center;
         height: 100vh;
      }

      .message {
         position: fixed;
         top: 20px;
         left: 50%;
         transform: translateX(-50%);
         background: #e74c3c;
         color: #fff;
         padding: 10px 20px;
         border-radius: 8px;
         display: flex;
         align-items: center;
         gap: 10px;
         box-shadow: 0 5px 15px rgba(0,0,0,0.2);
         z-index: 1000;
      }
      .message i {
         cursor: pointer;
      }

      .form-container {
         background: #fff;
         padding: 40px 30px;
         border-radius: 20px;
         box-shadow: 0 10px 30px rgba(106, 90, 205, 0.15);
         width: 350px;
         text-align: center;
      }

      .form-container h3 {
         font-family: 'Playfair Display', serif;
         font-size: 2rem;
         color: #6a5acd;
         margin-bottom: 25px;
      }

      .form-container .box {
         width: 100%;
         padding: 12px 15px;
         margin: 10px 0;
         border: 1px solid #ccc;
         border-radius: 10px;
         font-size: 1rem;
      }

      .form-container .btn {
         width: 100%;
         padding: 12px;
         background: #6a5acd;
         color: #fff;
         border: none;
         border-radius: 10px;
         font-size: 1.1rem;
         font-weight: bold;
         cursor: pointer;
         transition: 0.3s;
      }
      .form-container .btn:hover {
         background: #5a49b5;
         transform: translateY(-2px);
      }

      .form-container p {
         margin-top: 15px;
         font-size: 0.95rem;
         color: #555;
      }

      .form-container p a {
         color: #6a5acd;
         text-decoration: none;
         font-weight: 600;
      }
      .form-container p a:hover {
         text-decoration: underline;
      }
   </style>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<section class="form-container">
   <form action="" method="post">
      <h3>Login Now</h3>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="submit" class="btn" name="submit" value="Login Now">
      <p>Don't have an account? <a href="register.php">Register Now</a></p>
   </form>
</section>

</body>
</html>
