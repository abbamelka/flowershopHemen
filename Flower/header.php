<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

    <div class="flex">

        <!-- Logo -->
        <a href="home.php" class="logo">Hemen flowers</a>

        <nav class="navbar" id="navbar">
            <ul>
                <li><a href="home.php">home</a></li>
                <li><a href="shop.php">shop</a></li>
                <li><a href="orders.php">orders</a></li>
                <li><a href="#">pages +</a>
                    <ul>
                        <li><a href="about.php">about</a></li>
                        <li><a href="contact.php">contact</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>

            <?php
                $select_wishlist_count = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
                $wishlist_num_rows = mysqli_num_rows($select_wishlist_count);
            ?>
            <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?php echo $wishlist_num_rows; ?>)</span></a>

            <?php
                $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $cart_num_rows = mysqli_num_rows($select_cart_count);
            ?>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_num_rows; ?>)</span></a>

            <!-- Profile/user button -->
            <div id="user-btn" class="fas fa-user"></div>
        </div>

        <div class="account-box" id="account-box">
            <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
        </div>

    </div>

</header>

<style>
    header a { text-decoration: none !important; }

    .header { background-color: #6a5acd; padding: 4px 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.15); position: sticky; top:0; z-index:1000; width:100%; }
    .flex { display:flex; justify-content:space-between; align-items:center; width:100%; margin:0 auto; padding:0 6px; }

    /* Logo - white text */
    .logo { font-size:1.2rem; font-weight:bold; color:#ffffff !important; font-family:'Playfair Display', serif; }

    .navbar ul { list-style:none; display:flex; margin:0; padding:0; }
    .navbar ul li { position:relative; margin:0 10px; }
    .navbar ul li a { color:#fff !important; font-size:0.85rem; font-weight:500; padding:1px 4px; }
    .navbar ul li a:hover { color:#e6e6ff; text-shadow:0 0 3px rgba(255,255,255,0.5); }

    .navbar ul ul { display:none; position:absolute; top:100%; left:0; background:#fff; padding:6px; border-radius:5px; box-shadow:0 5px 15px rgba(0,0,0,0.2); min-width:140px; z-index:100; }
    .navbar ul li:hover > ul { display:block; }
    .navbar ul ul li { margin:2px 0; }
    .navbar ul ul li a { color:#000 !important; display:block; padding:4px 6px; border-radius:4px; font-size:0.8rem; }
    .navbar ul ul li a:hover { background:#f0f0f0; color:#000; }

    .icons a, .icons .fas { color:#fff !important; margin-left:10px; font-size:0.9rem; }
    #menu-btn, #user-btn { cursor:pointer; }

    .account-box { display:none; position:absolute; top:100%; right:0; width:200px; background:#6a5acd; border-radius:6px; padding:8px; box-shadow:0 8px 20px rgba(0,0,0,0.2); color:#fff; z-index:1000; }
    .account-box p { margin:4px 0; font-size:0.8rem; color:#fff; }
    .account-box .delete-btn { display:block; text-align:center; background:#fff; color:#6a5acd; padding:5px; border-radius:5px; margin-top:6px; font-weight:bold; text-decoration:none; }
    .account-box.active { display:block; }

    /* Responsive */
    @media (max-width:768px){
        .navbar { position:fixed; top:0; left:-100%; width:70%; height:100%; background:#6a5acd; flex-direction:column; padding-top:50px; transition:0.3s; overflow-y:auto; z-index:999; }
        .navbar.active { left:0; }
        .navbar ul { flex-direction:column; }
        .navbar ul li { margin:10px 0; }
        .navbar ul ul { position:static; background:#fff; padding:5px; min-width:100%; display:none; }
        .navbar ul li:hover > ul { display:block; }
        #menu-btn { display:block; font-size:1.3rem; }
    }

    @media (min-width:769px){ #menu-btn { display:none; } }
</style>

<script>
    const userBtn = document.getElementById('user-btn');
    const accountBox = document.getElementById('account-box');
    const menuBtn = document.getElementById('menu-btn');
    const navbar = document.getElementById('navbar');

    userBtn.addEventListener('click', e => {
        e.stopPropagation();
        accountBox.classList.toggle('active');
    });

    menuBtn.addEventListener('click', e => {
        e.stopPropagation();
        navbar.classList.toggle('active');
    });

    document.addEventListener('click', e => {
        if(!accountBox.contains(e.target) && !userBtn.contains(e.target)) accountBox.classList.remove('active');
        if(!navbar.contains(e.target) && !menuBtn.contains(e.target)) navbar.classList.remove('active');
    });
</script>
