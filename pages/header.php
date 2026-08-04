<header>
    <!-- upper header part -->
    <header-top class="top-header">
        <!-- Left Arrow -->
        <button class="arrow left-arrow" id="prevAnnouncement">
            <!-- <i class="fa-solid  header_left_arrow">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40" focusable="false"><path d="m15.5 0.932-4.3 4.38 14.5 14.6-14.5 14.5 4.3 4.4 14.6-14.6 4.4-4.3-4.4-4.4-14.6-14.6z"></path></svg>
            </i> -->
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
                if(isset($_SESSION["user_email"])){
            ?>
            <div class="user-dropdown">
                <button class="user-btn" id="userBtn">
                    Hi
                    <?php echo $_SESSION["user_email"]; ?>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="#">My Account</a>
                    <a href="#">Orders</a>
                    <a href="#">Wishlist</a>
                    <a id="logoutBtn" href="">Logout</a>
                </div>
            </div>
            <?php
                } else {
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
    </header-top>
    <!-- navbar of the website -->
    <div class="nav_container">
        <div class="bar_icon">
            <i class="fa-solid "><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                    viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="icon icon-hamburger">
                    <path fill="#000"
                        d="M21.5 17a.5.5 0 0 1 0 1h-19a.5.5 0 0 1 0-1zm0-10a.5.5 0 0 1 0 1h-19a.5.5 0 0 1 0-1z"></path>
                </svg></i>
        </div>
        <div>
            <img src="https://levi.in/cdn/shop/files/logo_his_res.png?v=1697785388&width=136" alt="Levi's Logo"
                width="65px" height="25px">
        </div>
        <nav class="nav_links">
            <ul>
                <li data-category="mens-shirts" class="sale"><a href="">Sale</a></li>
                <li data-menu="men"><a href="#">Men</a></li>
                <li data-menu="women"><a href="#">Women</a></li>
                <li data-menu="kids"><a href="#">Kids</a></li>
                <li data-category="beauty"><a href="">Blog</a></li>
                <li data-category="mens-shoes"><a href=""><span>Featured Collections</span></a></li>
            </ul>
        </nav>
        <div class="right_icons">
            <i class="fa-solid nav_search_icon "><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="20px" height="20px"
                    viewBox="0 0 119.828 122.88" enable-background="new 0 0 119.828 122.88" xml:space="preserve"
                    class="icon icon-search">
                    <g>
                        <path
                            d="M48.319,0C61.662,0,73.74,5.408,82.484,14.152c8.744,8.744,14.152,20.823,14.152,34.166 c0,12.809-4.984,24.451-13.117,33.098c0.148,0.109,0.291,0.23,0.426,0.364l34.785,34.737c1.457,1.449,1.465,3.807,0.014,5.265 c-1.449,1.458-3.807,1.464-5.264,0.015L78.695,87.06c-0.221-0.22-0.408-0.46-0.563-0.715c-8.213,6.447-18.564,10.292-29.814,10.292 c-13.343,0-25.423-5.408-34.167-14.152C5.408,73.741,0,61.661,0,48.318s5.408-25.422,14.152-34.166C22.896,5.409,34.976,0,48.319,0 L48.319,0z M77.082,19.555c-7.361-7.361-17.53-11.914-28.763-11.914c-11.233,0-21.403,4.553-28.764,11.914 C12.194,26.916,7.641,37.085,7.641,48.318c0,11.233,4.553,21.403,11.914,28.764c7.36,7.361,17.53,11.914,28.764,11.914 c11.233,0,21.402-4.553,28.763-11.914c7.361-7.36,11.914-17.53,11.914-28.764C88.996,37.085,84.443,26.916,77.082,19.555 L77.082,19.555z">
                        </path>
                    </g>
                </svg></i>

            <input type="text" id="searchInput" placeholder="Tell us what you are looking for">
            <i class="fa-solid nav_user_icon "><svg width="22" height="22" viewBox="0 0 22 24" fill="none" class="icon"
                    id="svgkp" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 21V19.5C1 17.29 2.79 15.5 5 15.5H13C15.21 15.5 17 17.29 17 19.5V21"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                    <path
                        d="M8.84998 11.9199C11.3353 11.9199 13.35 9.9052 13.35 7.41992C13.35 4.93464 11.3353 2.91992 8.84998 2.91992C6.36469 2.91992 4.34998 4.93464 4.34998 7.41992C4.34998 9.9052 6.36469 11.9199 8.84998 11.9199Z"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                    <path
                        d="M19.8855 11.8047C20.5863 11.0339 20.0394 9.7975 18.9976 9.7975H16.0286L17.889 2.791C18.2115 1.57631 16.6867 0.745902 15.8413 1.67584L16.4209 2.20279L15.8413 1.67584L6.27813 12.1953C5.57736 12.9661 6.12429 14.2025 7.16606 14.2025H10.135L8.27467 21.209C7.95214 22.4237 9.47701 23.2541 10.3224 22.3242L9.75271 21.8063L10.3224 22.3242L19.8855 11.8047Z"
                        fill="url(#paint0_linear_1777_502)"></path>
                    <path
                        d="M19.8855 11.8047C20.5863 11.0339 20.0394 9.7975 18.9976 9.7975H16.0286L17.889 2.791C18.2115 1.57631 16.6867 0.745902 15.8413 1.67584L16.4209 2.20279L15.8413 1.67584L6.27813 12.1953C5.57736 12.9661 6.12429 14.2025 7.16606 14.2025H10.135L8.27467 21.209C7.95214 22.4237 9.47701 23.2541 10.3224 22.3242L9.75271 21.8063L10.3224 22.3242L19.8855 11.8047Z"
                        fill="#FEA200"></path>
                    <path
                        d="M19.8855 11.8047C20.5863 11.0339 20.0394 9.7975 18.9976 9.7975H16.0286L17.889 2.791C18.2115 1.57631 16.6867 0.745902 15.8413 1.67584L16.4209 2.20279L15.8413 1.67584L6.27813 12.1953C5.57736 12.9661 6.12429 14.2025 7.16606 14.2025H10.135L8.27467 21.209C7.95214 22.4237 9.47701 23.2541 10.3224 22.3242L9.75271 21.8063L10.3224 22.3242L19.8855 11.8047Z"
                        stroke="#fff" stroke-width="1.6"></path>
                    <defs>
                        <linearGradient id="paint0_linear_1777_502" x1="13.0818" y1="7.59083" x2="13.0818" y2="18.6367"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FFD100"></stop>
                            <stop offset="1" stop-color="#FEA200"></stop>
                        </linearGradient>
                    </defs>
                </svg></i>
            <i class="fa-regular fa-heart"></i>
            <i class="fa-solid"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                    fill="none" class="icon icon-cart-empty lg:tw-hidden tw-block">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M4.21948 4.57811C4.21954 2.7516 5.70024 1.27094 7.52677 1.27094C9.3533 1.27094 10.834 2.7516 10.8341 4.57811H4.21948ZM3.21948 5.57811V8.38541C3.21948 8.66155 3.44334 8.88541 3.71948 8.88541C3.99562 8.88541 4.21948 8.66155 4.21948 8.38541V5.57811L10.8345 5.57811V8.38541C10.8345 8.66155 11.0583 8.88541 11.3345 8.88541C11.6106 8.88541 11.8345 8.66155 11.8345 8.38541V5.57811H13.1799L14.0463 15H1.00007L1.78523 5.57811H3.21948ZM3.21948 4.57811C3.21954 2.19931 5.14796 0.270935 7.52677 0.270935C9.89834 0.270935 11.8222 2.18757 11.834 4.55637C11.8343 4.56358 11.8345 4.57083 11.8345 4.57811H13.1799C13.6967 4.57811 14.1284 4.97191 14.1757 5.48655L15.0421 14.9084C15.096 15.4944 14.6347 16 14.0463 16H1.00007C0.415029 16 -0.0450616 15.5 0.00352332 14.917L0.788681 5.49507C0.831872 4.97677 1.26514 4.57811 1.78523 4.57811H3.21948Z"
                        fill="black"></path>
                </svg></i>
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