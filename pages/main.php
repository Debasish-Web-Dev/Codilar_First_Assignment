<main>
    <!-- main header part -->
    <div class="main_container">
        <div class="discount_image">
            <img src="https://levi.in/cdn/shop/files/strip-1440x200_5.jpg?v=1784112760&" alt="Levi's Discount card">
        </div>
        <div class="main_content">
            <div class="filter_button">
                <button>☰ FILTERS</button>
            </div>
            <div class="collection_header">
                <h1>END OF SEASON SALE</h1>
            </div>
            <!-- <div class="sort_button">
                    <select>
                        <option>SORT BY: Featured</option>
                    </select>
                </div> -->
            <div class="sort_button">
                <button id="openSort">
                    SORT BY: Featured
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
            </div>
        </div>
        <p class="filter_count">Showing 2142 products</p>
        <!-- filter content part -->
        <div class="filter_content">
            <div class="filter_heading">
                <h2>FILTER FOR YOU</h2>
            </div>
            <div class="filter_options">
                <div class="filter_tabs">
                    <span class="active">GENDER</span>
                    <span>CATEGORIES</span>
                    <span>STYLE</span>
                    <span>SIZE</span>
                    <span>PATTERN</span>
                    <span>COLOR</span>
                    <span>DISCOUNT</span>
                </div>
                <div class="filter_chips">
                    <button>MEN</button>
                    <button>WOMEN</button>
                    <button>UNISEX</button>
                </div>
            </div>
        </div>

        <?php include("./pages/product.php") ?>
    </div>
</main>