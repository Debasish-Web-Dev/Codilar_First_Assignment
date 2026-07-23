

<header>
    
        <!-- upper header part -->

        <header class="top-header">
        
            <!-- Left Arrow -->
            <button class="arrow left-arrow" id="prevAnnouncement">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        
            <!-- Announcement -->
        
            <div class="announcement-container">
        
                <div class="announcement-slider">
        
                    <p class="announcement active">
                        🔥 Never Before, Never Again – Up to 60% Off.
                        <a href="#">LIVE NOW</a>
                    </p>
        
                    <p class="announcement">
                        Flat ₹500 OFF On Orders Above ₹2999.
                        <a href="#">SHOP NOW</a>
                    </p>
        
                    <p class="announcement">
                        Free Shipping On Prepaid Orders.
                        <a href="#">KNOW MORE</a>
                    </p>
        
                </div>
        
            </div>
        
            <!-- Right Side -->
        
            <div class="top-right">

<?php
if(isset($_SESSION["user_email"]))
{
?>

<div class="user-dropdown">

    <button class="user-btn" id="userBtn">

        Hi <?php echo $_SESSION["user_email"]; ?>

        <i class="fa-solid fa-chevron-down"></i>

    </button>

    <div class="dropdown-menu" id="dropdownMenu">

        <a href="#">My Account</a>

        <a href="#">Orders</a>

        <a href="#">Wishlist</a>

        <a href="logout.php">Logout</a>

    </div>

</div>

<?php
}
else
{
?>

<button id="openPopup">
    Sign In
</button>

<?php
}
?>

<img src="https://upload.wikimedia.org/wikipedia/commons/b/bc/Flag_of_India.png" class="flag">

</div>
        
            <!-- Right Arrow -->
        
            <button class="arrow right-arrow" id="nextAnnouncement">
        
                <i class="fa-solid fa-chevron-right"></i>
        
            </button>
        
        </header>


    
        <!-- navbar of the website -->
    
        <div class="nav_container">
            <div class="bar_icon">
                <i class="fa-solid fa-bars"></i>
            </div>
            <div>
                <img src="https://levi.in/cdn/shop/files/logo_his_res.png?v=1697785388&width=136" alt="Levi's Logo"
                    width="65px" height="25px">
            </div>
            <nav class="nav_links">
                <ul>
                    <li data-category="mens-shirts" class="sale"><a href="">SALE</a></li>
                    <li data-category="mens-shirts"><a href="">MEN</a></li>
                    <li data-category="womens-dresses"><a href="">WOMEN</a></li>
                    <li data-category="tops"><a href="">NEW ARRIVALS</a></li>
                    <li data-category="beauty"><a href="">BLOG</a></li>
                    <li data-category="mens-shoes"><a href="">FEATURED COLLECTIONS</a></li>
                </ul>
            </nav>
            <div class="right_icons">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Tell us what you are looking for">
                <i class="fa-solid fa-user-plus"></i>
                <i class="fa-regular fa-heart"></i>
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>


        <div id="megaMenu" class="mega_menu">

            Loading...

        </div>  


        <div class="display_nav_container">
            <nav class="display_nav_links">
                <ul>
                    <li><a href="">Discover</a></li>
                    <li><a href="">Jeans</a></li>
                    <li><a href="">Shirts</a></li>
                    <li><a href="">T-shirts</a></li>
                    <li><a href="">Polos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    